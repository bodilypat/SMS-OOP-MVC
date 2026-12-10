<?php

declare(strict_types=1);

/**
 * Manages product details belonging to supplier purchase orders.
 *
 * Expected table: purchase_items
 * Columns: id, purchase_id, product_id, quantity, unit_price
 */
class PurchaseItemService
{
    public function __construct(private PDO $db)
    {
    }

    /** Add a product to a purchase order and return its item ID. */
    public function create(int $purchaseId, int $productId, float $quantity, float $unitPrice): int
    {
        $this->validateValues($purchaseId, $productId, $quantity, $unitPrice);

        $statement = $this->db->prepare(
            'INSERT INTO purchase_items (purchase_id, product_id, quantity, unit_price)
             VALUES (:purchase_id, :product_id, :quantity, :unit_price)'
        );
        $statement->execute([
            'purchase_id' => $purchaseId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /** Return all product details for a purchase order. */
    public function getByPurchaseId(int $purchaseId): array
    {
        $statement = $this->db->prepare(
            'SELECT id, purchase_id, product_id, quantity, unit_price,
                    quantity * unit_price AS line_total
             FROM purchase_items
             WHERE purchase_id = :purchase_id
             ORDER BY id'
        );
        $statement->execute(['purchase_id' => $purchaseId]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Return one purchase item, or null when it does not exist. */
    public function getById(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, purchase_id, product_id, quantity, unit_price,
                    quantity * unit_price AS line_total
             FROM purchase_items
             WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $item = $statement->fetch(PDO::FETCH_ASSOC);

        return $item === false ? null : $item;
    }

    /** Update product details for an existing purchase item. */
    public function update(int $id, int $productId, float $quantity, float $unitPrice): bool
    {
        $this->validateValues(1, $productId, $quantity, $unitPrice);

        $statement = $this->db->prepare(
            'UPDATE purchase_items
             SET product_id = :product_id, quantity = :quantity, unit_price = :unit_price
             WHERE id = :id'
        );
        $statement->execute([
            'id' => $id,
            'product_id' => $productId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
        ]);

        return $statement->rowCount() > 0;
    }

    /** Remove a product detail from a purchase order. */
    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM purchase_items WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    /** Calculate the total value of all items in a purchase order. */
    public function getPurchaseTotal(int $purchaseId): float
    {
        $statement = $this->db->prepare(
            'SELECT COALESCE(SUM(quantity * unit_price), 0)
             FROM purchase_items
             WHERE purchase_id = :purchase_id'
        );
        $statement->execute(['purchase_id' => $purchaseId]);

        return (float) $statement->fetchColumn();
    }

    private function validateValues(int $purchaseId, int $productId, float $quantity, float $unitPrice): void
    {
        if ($purchaseId < 1 || $productId < 1) {
            throw new InvalidArgumentException('Purchase and product IDs must be positive.');
        }

        if ($quantity <= 0 || $unitPrice < 0) {
            throw new InvalidArgumentException('Quantity must be positive and unit price cannot be negative.');
        }
    }
}