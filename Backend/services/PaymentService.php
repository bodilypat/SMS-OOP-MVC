<!-- Payment service for managing customer payments and refunds.
     Expects a `payments` table with columns: id, customer_id, sale_id, amount, payment_date, payment_method, status.
     Optionally reads from a `refunds` table with columns: id, payment_id, amount, refund_date, reason, status.
 -->

<?php

class PaymentService
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Record a payment and, when present, update the linked sale. */
    public function recordPayment(array $data): array
    {
        $customerId = (int) ($data['customer_id'] ?? 0);
        $saleId = isset($data['sale_id']) ? (int) $data['sale_id'] : null;
        $amount = (float) ($data['amount'] ?? 0);
        $paymentDate = $data['payment_date'] ?? date('Y-m-d H:i:s');
        $method = trim((string) ($data['payment_method'] ?? ''));

        if ($customerId <= 0 || $amount <= 0) {
            throw new InvalidArgumentException('A valid customer and positive payment amount are required.');
        }

        $this->db->beginTransaction();

        try {
            $sql = 'INSERT INTO payments (customer_id, sale_id, amount, payment_date, payment_method, status)
                    VALUES (:customer_id, :sale_id, :amount, :payment_date, :payment_method, :status)';
            $statement = $this->db->prepare($sql);
            $statement->execute([
                'customer_id' => $customerId,
                'sale_id' => $saleId,
                'amount' => $amount,
                'payment_date' => $paymentDate,
                'payment_method' => $method,
                'status' => 'completed'
            ]);

            $paymentId = (int) $this->db->lastInsertId();

            if ($saleId) {
                $this->updateSalePaymentStatus($saleId);
            }

            $this->db->commit();

            return $this->getPaymentById($paymentId);
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    /** Issue a full or partial refund for a completed payment. */
    public function refundPayment(int $paymentId, float $amount, ?string $reason = null): array
    {
        if ($paymentId <= 0 || $amount <= 0) {
            throw new InvalidArgumentException('A valid payment and positive refund amount are required.');
        }

        $this->db->beginTransaction();

        try {
            $payment = $this->getPaymentForUpdate($paymentId);
            $refunded = $this->getRefundedAmount($paymentId);
            $available = (float) $payment['amount'] - $refunded;

            if ($amount > $available + 0.00001) {
                throw new RuntimeException('Refund amount exceeds the refundable balance.');
            }

            $statement = $this->db->prepare(
                'INSERT INTO refunds (payment_id, amount, refund_date, reason, status)
                 VALUES (:payment_id, :amount, :refund_date, :reason, :status)'
            );
            $statement->execute([
                'payment_id' => $paymentId,
                'amount' => $amount,
                'refund_date' => date('Y-m-d H:i:s'),
                'reason' => $reason,
                'status' => 'completed'
            ]);

            $newRefunded = $refunded + $amount;
            $paymentStatus = abs($newRefunded - (float) $payment['amount']) <= 0.00001
                ? 'refunded'
                : 'partially_refunded';

            $statement = $this->db->prepare('UPDATE payments SET status = :status WHERE id = :id');
            $statement->execute(['status' => $paymentStatus, 'id' => $paymentId]);

            if (!empty($payment['sale_id'])) {
                $this->updateSalePaymentStatus((int) $payment['sale_id']);
            }

            $refundId = (int) $this->db->lastInsertId();
            $this->db->commit();

            $refund = $this->getRefundById($refundId);
            $refund['payment_status'] = $paymentStatus;
            return $refund;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function getPaymentById(int $paymentId): array
    {
        $statement = $this->db->prepare('SELECT * FROM payments WHERE id = :id');
        $statement->execute(['id' => $paymentId]);
        $payment = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$payment) {
            throw new RuntimeException('Payment not found.');
        }

        $payment['refunded_amount'] = $this->getRefundedAmount($paymentId);
        return $payment;
    }

    public function getPaymentsByCustomer(int $customerId): array
    {
        $statement = $this->db->prepare(
            'SELECT * FROM payments WHERE customer_id = :customer_id ORDER BY payment_date DESC, id DESC'
        );
        $statement->execute(['customer_id' => $customerId]);
        $payments = $statement->fetchAll(PDO::FETCH_ASSOC);

        foreach ($payments as &$payment) {
            $payment['refunded_amount'] = $this->getRefundedAmount((int) $payment['id']);
        }

        return $payments;
    }

    public function getRefundById(int $refundId): array
    {
        $statement = $this->db->prepare('SELECT * FROM refunds WHERE id = :id');
        $statement->execute(['id' => $refundId]);
        $refund = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$refund) {
            throw new RuntimeException('Refund not found.');
        }

        return $refund;
    }

    private function getPaymentForUpdate(int $paymentId): array
    {
        $statement = $this->db->prepare(
            'SELECT * FROM payments WHERE id = :id FOR UPDATE'
        );
        $statement->execute(['id' => $paymentId]);
        $payment = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$payment) {
            throw new RuntimeException('Payment not found.');
        }

        if (($payment['status'] ?? '') === 'refunded') {
            throw new RuntimeException('This payment has already been fully refunded.');
        }

        return $payment;
    }

    private function getRefundedAmount(int $paymentId): float
    {
        $statement = $this->db->prepare(
            'SELECT COALESCE(SUM(amount), 0) FROM refunds
             WHERE payment_id = :payment_id AND status = :status'
        );
        $statement->execute(['payment_id' => $paymentId, 'status' => 'completed']);
        return (float) $statement->fetchColumn();
    }

    private function updateSalePaymentStatus(int $saleId): void
    {
        $statement = $this->db->prepare(
            'SELECT COALESCE(SUM(amount), 0) FROM payments
             WHERE sale_id = :sale_id AND status != :cancelled'
        );
        $statement->execute(['sale_id' => $saleId, 'cancelled' => 'cancelled']);
        $paid = (float) $statement->fetchColumn();

        $statement = $this->db->prepare('SELECT total_amount FROM sales WHERE id = :id');
        $statement->execute(['id' => $saleId]);
        $saleTotal = $statement->fetchColumn();

        if ($saleTotal === false) {
            return;
        }

        $refunds = $this->db->prepare(
            'SELECT COALESCE(SUM(r.amount), 0)
             FROM refunds r
             INNER JOIN payments p ON p.id = r.payment_id
             WHERE p.sale_id = :sale_id AND r.status = :status'
        );
        $refunds->execute(['sale_id' => $saleId, 'status' => 'completed']);
        $paid -= (float) $refunds->fetchColumn();

        $status = $paid >= (float) $saleTotal ? 'paid' : 'partially_paid';
        if ($paid <= 0) {
            $status = 'pending';
        }

        $statement = $this->db->prepare('UPDATE sales SET payment_status = :status WHERE id = :id');
        $statement->execute(['status' => $status, 'id' => $saleId]);
    }
}
