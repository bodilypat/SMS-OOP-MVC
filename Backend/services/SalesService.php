<?php

/**
 * Creates sales transactions and retrieves sales totals.
 * Expects a `sales` table with columns: id, product_id, quantity,
 * total_price, sale_date.
 */
class SalesService
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Record a sale and return its generated ID and calculated total.
     * The caller supplies the unit price; total_price stores the sale total.
     */
    public function createSale(int $productId, int $quantity, float $unitPrice, ?string $saleDate = null): array
    {
        if ($productId <= 0 || $quantity <= 0 || !is_finite($unitPrice) || $unitPrice < 0) {
            throw new InvalidArgumentException('Product, quantity, and price must be valid.');
        }

        $totalPrice = round($quantity * $unitPrice, 2);
        $saleDate = $saleDate ?? date('Y-m-d H:i:s');

        $this->db->beginTransaction();
        try {
            $statement = $this->db->prepare(
                'INSERT INTO sales (product_id, quantity, total_price, sale_date)
                 VALUES (:product_id, :quantity, :total_price, :sale_date)'
            );
            $statement->execute([
                ':product_id' => $productId,
                ':quantity' => $quantity,
                ':total_price' => $totalPrice,
                ':sale_date' => $saleDate,
            ]);

            $saleId = (int) $this->db->lastInsertId();
            $this->db->commit();

            return ['id' => $saleId, 'total_price' => $totalPrice];
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    /** Return the total revenue and number of sales, optionally for a date range. */
    public function getTotals(?string $from = null, ?string $to = null): array
    {
        $conditions = [];
        $parameters = [];

        if ($from !== null) {
            $conditions[] = 'sale_date >= :from_date';
            $parameters[':from_date'] = $from;
        }
        if ($to !== null) {
            $conditions[] = 'sale_date <= :to_date';
            $parameters[':to_date'] = $to;
        }

        $sql = 'SELECT COALESCE(SUM(total_price), 0) AS total_revenue,
                       COUNT(*) AS sale_count,
                       COALESCE(SUM(quantity), 0) AS units_sold
                FROM sales';
        if ($conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $statement = $this->db->prepare($sql);
        $statement->execute($parameters);
        $totals = $statement->fetch(PDO::FETCH_ASSOC);

        return [
            'total_revenue' => (float) $totals['total_revenue'],
            'sale_count' => (int) $totals['sale_count'],
            'units_sold' => (int) $totals['units_sold'],
        ];
    }
}