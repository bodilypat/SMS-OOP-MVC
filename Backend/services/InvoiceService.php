<!-- Invoice service for managing invoices and calculating customer balances.
     Expects an `invoices` table with columns: id, customer_id, total_amount, invoice_date.
     Optionally reads from a `payments` table with columns: id, customer_id, amount, payment_date.
 -->

<?php

/**
 * Handles invoice records and customer balances.
 */
class InvoiceService
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Create an invoice and return the inserted invoice ID.
 */
    public function createInvoice(int $customerId, float $totalAmount, ?string $invoiceDate = null): int
    {
        if ($customerId <= 0) {
            throw new InvalidArgumentException('A valid customer ID is required.');
        }

        if (!is_finite($totalAmount) || $totalAmount < 0) {
            throw new InvalidArgumentException('The invoice total must be a valid positive amount.');
        }

        $date = $invoiceDate ?: date('Y-m-d');
        $timestamp = strtotime($date);
        if ($timestamp === false) {
            throw new InvalidArgumentException('The invoice date is invalid.');
        }

        $stmt = $this->db->prepare(
            'INSERT INTO invoices (customer_id, total_amount, invoice_date) VALUES (:customer_id, :total_amount, :invoice_date)' 
        );
        $stmt->execute([
            ':customer_id' => $customerId,
            ':total_amount' => round($totalAmount, 2),
            ':invoice_date' => date('Y-m-d', $timestamp),
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Calculate the outstanding balance for a customer.
     * Paid total is read from the payments table when that table is available.
     */
    public function calculateBalance(int $customerId): float
    {
        if ($customerId <= 0) {
            throw new InvalidArgumentException('A valid customer ID is required.');
        }

        $invoiceStmt = $this->db->prepare(
            'SELECT COALESCE(SUM(total_amount), 0) FROM invoices WHERE customer_id = :customer_id'
        );
        $invoiceStmt->execute([':customer_id' => $customerId]);
        $totalInvoiced = (float) $invoiceStmt->fetchColumn();

        $paid = 0.0;
        $paymentTable = $this->db->query("SHOW TABLES LIKE 'payments'")->fetchColumn();
        if ($paymentTable !== false) {
            $paymentStmt = $this->db->prepare(
                'SELECT COALESCE(SUM(amount), 0) FROM payments WHERE customer_id = :customer_id'
            );
            $paymentStmt->execute([':customer_id' => $customerId]);
            $paid = (float) $paymentStmt->fetchColumn();
        }

        return round(max(0, $totalInvoiced - $paid), 2);
    }
}

