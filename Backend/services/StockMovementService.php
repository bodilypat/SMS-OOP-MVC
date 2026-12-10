<!-- 
 * Manages stock movements for products.
 *
 * Expected table: stock_movements
 * Columns: id, product_id, quantity, movement_type, created_at
 -->

<?php

class StockMovementService
{
    /** @var PDO */
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Record a stock movement.
     *
     * @param int    $productId
     * @param int    $quantity
     * @param string $movementType Example: IN, OUT, SALE, PURCHASE or ADJUSTMENT
     * @return int   The new movement id
     */
    public function recordMovement($productId, $quantity, $movementType)
    {
        $productId = (int) $productId;
        $quantity = (int) $quantity;

        if ($productId <= 0) {
            throw new InvalidArgumentException('Invalid product id');
        }
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Quantity must be greater than zero');
        }

        $movementType = strtoupper(trim((string) $movementType));
        if ($movementType === '') {
            throw new InvalidArgumentException('Movement type is required');
        }

        $sql = 'INSERT INTO stock_movements
                    (product_id, quantity, movement_type, created_at)
                VALUES
                    (:product_id, :quantity, :movement_type, NOW())';

        $statement = $this->db->prepare($sql);
        $statement->execute([
            ':product_id' => $productId,
            ':quantity' => $quantity,
            ':movement_type' => $movementType
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Get stock movement history, newest first.
     *
     * Supported filters:
     *  - product_id
     *  - movement_type
     *  - from
     *  - to
     *  - limit
     *  - offset
     */
    public function getHistory(array $filters = [])
    {
        $where = [];
        $parameters = [];

        if (!empty($filters['product_id'])) {
            $where[] = 'product_id = :product_id';
            $parameters[':product_id'] = (int) $filters['product_id'];
        }

        if (!empty($filters['movement_type'])) {
            $where[] = 'movement_type = :movement_type';
            $parameters[':movement_type'] = strtoupper(trim((string) $filters['movement_type']));
        }

        if (!empty($filters['from'])) {
            $where[] = 'created_at >= :from_date';
            $parameters[':from_date'] = $filters['from'];
        }

        if (!empty($filters['to'])) {
            $where[] = 'created_at <= :to_date';
            $parameters[':to_date'] = $filters['to'];
        }

        $sql = 'SELECT id, product_id, quantity, movement_type, created_at
                FROM stock_movements';

        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY created_at DESC, id DESC';

        $limit = isset($filters['limit']) ? max(1, (int) $filters['limit']) : 100;
        $offset = isset($filters['offset']) ? max(0, (int) $filters['offset']) : 0;
        $sql .= ' LIMIT :limit OFFSET :offset';

        $statement = $this->db->prepare($sql);
        foreach ($parameters as $name => $value) {
            $statement->bindValue($name, $value);
        }
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStockMovementHistory(array $filters = [])
    {
        return $this->getHistory($filters);
    }

    public function getAllMovements()
    {
        return $this->getHistory();
    }
}
