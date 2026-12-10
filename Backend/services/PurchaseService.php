<?php

/**
 * Handles supplier purchase orders for the sales management system.
 *
 * Expected purchases columns: id, supplier_id, product_id, quantity,
 * purchase_date, total_amount, status. The caller should configure PDO to
 * throw exceptions on database errors.
 */
class PurchaseService
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Create a purchase order and return its generated ID. */
    public function create(array $purchase): int
    {
        $supplierId = filter_var($purchase['supplier_id'] ?? null, FILTER_VALIDATE_INT);
        $productId = filter_var($purchase['product_id'] ?? null, FILTER_VALIDATE_INT);
        $quantity = filter_var($purchase['quantity'] ?? null, FILTER_VALIDATE_INT);
        $unitPrice = filter_var($purchase['unit_price'] ?? null, FILTER_VALIDATE_FLOAT);

        if (!$supplierId || !$productId || !$quantity || $quantity < 1 ||
            $unitPrice === false || $unitPrice < 0) {
            throw new InvalidArgumentException('Supplier, product, positive quantity, and non-negative unit price are required.');
        }

        $status = $purchase['status'] ?? 'pending';
        if (!in_array($status, ['pending', 'received', 'cancelled'], true)) {
            throw new InvalidArgumentException('Status must be pending, received, or cancelled.');
        }

        try {
            $date = new DateTimeImmutable($purchase['purchase_date'] ?? 'now');
        } catch (Exception $exception) {
            throw new InvalidArgumentException('Invalid purchase date.', 0, $exception);
        }

        $statement = $this->db->prepare(
            'INSERT INTO purchases (supplier_id, product_id, quantity, purchase_date, total_amount, status)
             VALUES (:supplier_id, :product_id, :quantity, :purchase_date, :total_amount, :status)'
        );
        $statement->execute([
            'supplier_id' => $supplierId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'purchase_date' => $date->format('Y-m-d H:i:s'),
            'total_amount' => round($quantity * $unitPrice, 2),
            'status' => $status,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /** Find one purchase order by ID. */
    public function findById(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM purchases WHERE id = :id');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : $row;
    }

    /** List purchase orders, optionally filtered by supplier or status. */
    public function list(?int $supplierId = null, ?string $status = null): array
    {
        if ($status !== null && !in_array($status, ['pending', 'received', 'cancelled'], true)) {
            throw new InvalidArgumentException('Invalid purchase status.');
        }

        $conditions = [];
        $parameters = [];
        if ($supplierId !== null) {
            $conditions[] = 'supplier_id = :supplier_id';
            $parameters['supplier_id'] = $supplierId;
        }
        if ($status !== null) {
            $conditions[] = 'status = :status';
            $parameters['status'] = $status;
        }

        $sql = 'SELECT * FROM purchases';
        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY purchase_date DESC, id DESC';

        $statement = $this->db->prepare($sql);
        $statement->execute($parameters);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Change a purchase order's status. */
    public function updateStatus(int $id, string $status): bool
    {
        if (!in_array($status, ['pending', 'received', 'cancelled'], true)) {
            throw new InvalidArgumentException('Status must be pending, received, or cancelled.');
        }

        $statement = $this->db->prepare('UPDATE purchases SET status = :status WHERE id = :id');
        $statement->execute(['status' => $status, 'id' => $id]);

        return $statement->rowCount() > 0;
    }
}