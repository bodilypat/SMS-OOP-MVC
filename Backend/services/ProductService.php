<?php
/**
 * Product service for managing product records.
 * Expects a `products` table with columns: id, name, description, price, stock.
 */

declare(strict_types=1);

class ProductService
{
	public function __construct(private PDO $db)
	{
	}

	/** Return all products. */
	public function getAll(): array
	{
		$statement = $this->db->query(
			'SELECT id, name, description, price, stock FROM products ORDER BY id DESC'
		);

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	/** Return one product, or null when it does not exist. */
	public function getById(int $id): ?array
	{
		$statement = $this->db->prepare(
			'SELECT id, name, description, price, stock FROM products WHERE id = :id'
		);
		$statement->execute(['id' => $id]);
		$product = $statement->fetch(PDO::FETCH_ASSOC);

		return $product === false ? null : $product;
	}

	/** Create a product and return its new database ID. */
	public function create(array $data): int
	{
		$product = $this->validatedProductData($data);
		$statement = $this->db->prepare(
			'INSERT INTO products (name, description, price, stock)
			 VALUES (:name, :description, :price, :stock)'
		);
		$statement->execute($product);

		return (int) $this->db->lastInsertId();
	}

	/** Update a product; return false when the ID does not exist. */
	public function update(int $id, array $data): bool
	{
		$product = $this->validatedProductData($data);
		$product['id'] = $id;
		$statement = $this->db->prepare(
			'UPDATE products
			 SET name = :name, description = :description, price = :price, stock = :stock
			 WHERE id = :id'
		);
		$statement->execute($product);

		return $statement->rowCount() > 0 || $this->getById($id) !== null;
	}

	/** Delete a product; return whether a row was deleted. */
	public function delete(int $id): bool
	{
		$statement = $this->db->prepare('DELETE FROM products WHERE id = :id');
		$statement->execute(['id' => $id]);

		return $statement->rowCount() > 0;
	}

	/** Validate and normalize fields shared by product creation and updates. */
	private function validatedProductData(array $data): array
	{
		$name = trim((string) ($data['name'] ?? ''));
		if ($name === '') {
			throw new InvalidArgumentException('Product name is required.');
		}

		$rawPrice = $data['price'] ?? null;
		if (!is_numeric($rawPrice) || !is_finite((float) $rawPrice) || (float) $rawPrice < 0) {
			throw new InvalidArgumentException('Price must be a valid, non-negative number.');
		}

		$rawStock = $data['stock'] ?? null;
		$stock = filter_var($rawStock, FILTER_VALIDATE_INT);
		if ($stock === false || $stock < 0) {
			throw new InvalidArgumentException('Stock must be a non-negative integer.');
		}

		return [
			'name' => $name,
			'description' => isset($data['description']) ? trim((string) $data['description']) : null,
			'price' => (float) $rawPrice,
			'stock' => $stock,
		];
	}
}