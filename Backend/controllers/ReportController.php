<!-- Controller for generating sales, purchase, and inventory reports.
     File: Backend/controllers/ReportController.php
 -->

<?php

/** Generate sales, purchase, and inventory reports. */
class ReportController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function salesReport(?string $from = null, ?string $to = null): array
    {
        return $this->transactionReport('sales', 'sale_date', $from, $to);
    }

    public function purchasesReport(?string $from = null, ?string $to = null): array
    {
        return $this->transactionReport('purchases', 'purchase_date', $from, $to);
    }

    public function inventoryReport(): array
    {
        $items = $this->db->query(
            'SELECT id, name, quantity, unit_price,
                    quantity * unit_price AS inventory_value
             FROM products
             ORDER BY name'
        )->fetchAll(PDO::FETCH_ASSOC);

        return [
            'items' => $items,
            'total_items' => count($items),
            'total_quantity' => array_sum(array_column($items, 'quantity')),
            'total_value' => array_sum(array_column($items, 'inventory_value')),
        ];
    }

    private function transactionReport(
        string $table,
        string $dateColumn,
        ?string $from,
        ?string $to
    ): array {
        $conditions = [];
        $parameters = [];

        if ($from !== null && $from !== '') {
            $conditions[] = "$dateColumn >= :from_date";
            $parameters[':from_date'] = $from;
        }
        if ($to !== null && $to !== '') {
            $conditions[] = "$dateColumn < DATE_ADD(:to_date, INTERVAL 1 DAY)";
            $parameters[':to_date'] = $to;
        }

        $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
        $statement = $this->db->prepare(
            "SELECT * FROM $table$where ORDER BY $dateColumn DESC"
        );
        $statement->execute($parameters);
        $records = $statement->fetchAll(PDO::FETCH_ASSOC);

        return [
            'records' => $records,
            'total_records' => count($records),
            'total_amount' => array_sum(array_map(
                static fn(array $record): float => (float) ($record['total_amount'] ?? 0),
                $records
            )),
        ];
    }
}
