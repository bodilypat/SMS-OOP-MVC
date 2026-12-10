<?php
/**
 * Customer service for managing customer records.
 * Expects a `customers` table with columns: id, name, email, phone.
 */

class CustomerService
{
	private PDO $db;

	public function __construct(PDO $db)
	{
		$this->db = $db;
	}

	/** Create a customer and return its ID. */
	public function create(array $data): int
	{
		$customer = $this->validate($data);
		$this->assertEmailAvailable($customer['email']);

		$statement = $this->db->prepare(
			'INSERT INTO customers (name, email, phone) VALUES (:name, :email, :phone)'
		);
		$statement->execute($customer);

		return (int) $this->db->lastInsertId();
	}

	/** Return a customer by ID, or null when it does not exist. */
	public function getById(int $id): ?array
	{
		$this->validateId($id);
		$statement = $this->db->prepare('SELECT id, name, email, phone FROM customers WHERE id = :id');
		$statement->execute(['id' => $id]);
		$customer = $statement->fetch(PDO::FETCH_ASSOC);

		return $customer === false ? null : $customer;
	}

	/** Return all customers, ordered by ID. */
	public function getAll(): array
	{
		return $this->db->query('SELECT id, name, email, phone FROM customers ORDER BY id')
			->fetchAll(PDO::FETCH_ASSOC);
	}

	/** Update supplied fields and return false if the customer does not exist. */
	public function update(int $id, array $data): bool
	{
		$this->validateId($id);
		$existing = $this->getById($id);
		if ($existing === null) {
			return false;
		}

		$customer = $this->validate(array_merge($existing, $data));
		$this->assertEmailAvailable($customer['email'], $id);

		$statement = $this->db->prepare(
			'UPDATE customers SET name = :name, email = :email, phone = :phone WHERE id = :id'
		);
		$customer['id'] = $id;
		$statement->execute($customer);

		return true;
	}

	/** Delete a customer; return false if the customer does not exist. */
	public function delete(int $id): bool
	{
		$this->validateId($id);
		$statement = $this->db->prepare('DELETE FROM customers WHERE id = :id');
		$statement->execute(['id' => $id]);

		return $statement->rowCount() > 0;
	}

	private function validate(array $data): array
	{
		$name = trim((string) ($data['name'] ?? ''));
		$email = strtolower(trim((string) ($data['email'] ?? '')));
		$phone = trim((string) ($data['phone'] ?? ''));

		if ($name === '') {
			throw new InvalidArgumentException('Customer name is required.');
		}
		if (strlen($name) > 100) {
			throw new InvalidArgumentException('Customer name cannot exceed 100 characters.');
		}
		if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
			throw new InvalidArgumentException('A valid email address is required.');
		}
		if (strlen($phone) > 30) {
			throw new InvalidArgumentException('Phone number cannot exceed 30 characters.');
		}

		return [
			'name' => $name,
			'email' => $email,
			'phone' => $phone === '' ? null : $phone,
		];
	}

	private function assertEmailAvailable(string $email, ?int $exceptId = null): void
	{
		$sql = 'SELECT id FROM customers WHERE LOWER(email) = :email';
		$parameters = ['email' => $email];
		if ($exceptId !== null) {
			$sql .= ' AND id <> :id';
			$parameters['id'] = $exceptId;
		}

		$statement = $this->db->prepare($sql);
		$statement->execute($parameters);
		if ($statement->fetch(PDO::FETCH_ASSOC) !== false) {
			throw new InvalidArgumentException('A customer with this email already exists.');
		}
	}

	private function validateId(int $id): void
	{
		if ($id < 1) {
			throw new InvalidArgumentException('Customer ID must be a positive integer.');
		}
	}
}
