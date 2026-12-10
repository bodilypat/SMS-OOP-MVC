<?php
declare(strict_types=1);

/**
 * Manages report generation and retrieval.
 * Expected table: reports (id, title, content, created_at).
 */
class ReportService
{
	private PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
		$this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	}

	/**
	 * Return daily sales totals for the optional inclusive date range.
	 * Expects sales(total_amount, created_at).
	 */
	public function getSalesReport(?string $startDate = null, ?string $endDate = null): array
	{
		[$where, $parameters] = $this->dateFilter($startDate, $endDate);
		$sql = 'SELECT DATE(created_at) AS report_date, COUNT(*) AS transaction_count, '
			. 'COALESCE(SUM(total_amount), 0) AS total_amount FROM sales'
			. $where . ' GROUP BY DATE(created_at) ORDER BY report_date';

		return $this->fetchAll($sql, $parameters);
	}

	/** Expects purchases(total_amount, created_at). */
	public function getPurchaseReport(?string $startDate = null, ?string $endDate = null): array
	{
		[$where, $parameters] = $this->dateFilter($startDate, $endDate);
		$sql = 'SELECT DATE(created_at) AS report_date, COUNT(*) AS transaction_count, '
			. 'COALESCE(SUM(total_amount), 0) AS total_amount FROM purchases'
			. $where . ' GROUP BY DATE(created_at) ORDER BY report_date';

		return $this->fetchAll($sql, $parameters);
	}

	/** Calculates sales, purchase costs, and net profit for a date range. */
	public function getProfitReport(?string $startDate = null, ?string $endDate = null): array
	{
		[$where, $parameters] = $this->dateFilter($startDate, $endDate);
		$sales = $this->sumForPeriod('sales', $where, $parameters);
		$purchases = $this->sumForPeriod('purchases', $where, $parameters);

		return [
			'total_sales' => $sales,
			'total_purchases' => $purchases,
			'net_profit' => $sales - $purchases,
		];
	}

	/**
	 * Return current stock and its value per product.
	 * Expects products(id, name, quantity, price).
	 */
	public function getInventoryReport(): array
	{
		$sql = 'SELECT id, name, quantity, price, '
			. '(COALESCE(quantity, 0) * COALESCE(price, 0)) AS inventory_value '
			. 'FROM products ORDER BY name';

		return $this->fetchAll($sql, []);
	}

	/** @return array{0: string, 1: array<string, string>} */
	private function dateFilter(?string $startDate, ?string $endDate): array
	{
		$conditions = [];
		$parameters = [];
		if ($startDate !== null && $startDate !== '') {
			$conditions[] = 'DATE(created_at) >= :start_date';
			$parameters[':start_date'] = $startDate;
		}
		if ($endDate !== null && $endDate !== '') {
			$conditions[] = 'DATE(created_at) <= :end_date';
			$parameters[':end_date'] = $endDate;
		}

		return [$conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions), $parameters];
	}

	private function sumForPeriod(string $table, string $where, array $parameters): float
	{
		// $table is supplied only by the fixed internal callers above.
		$statement = $this->db->prepare(
			' SELECT COALESCE(SUM(total_amount), 0) FROM ' . $table . $where
		);
		$statement->execute($parameters);

		return (float) $statement->fetchColumn();
	}

	private function fetchAll(string $sql, array $parameters): array
	{
		$statement = $this->db->prepare($sql);
		$statement->execute($parameters);

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}
}
    
