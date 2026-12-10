<?php
declare(strict_types=1);

/**
 * Manages user accounts, authentication, and role-based permissions.
 * Expected table: users (id, username, password, role).
 */
class UserService
{
	private PDO $db;

	private const ROLE_PERMISSIONS = [
		'admin' => ['users.manage', 'sales.view', 'sales.manage', 'reports.view'],
		'manager' => ['sales.view', 'sales.manage', 'reports.view'],
		'sales' => ['sales.view', 'sales.manage'],
	];

	public function __construct(PDO $db)
	{
		$this->db = $db;
		$this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	}

	/** Create an account and return its generated ID. */
	public function create(string $username, string $password, string $role = 'sales'): int
	{
		$username = trim($username);
		if ($username === '' || $password === '') {
			throw new InvalidArgumentException('Username and password are required.');
		}
		$this->validateRole($role);

		$statement = $this->db->prepare(
			'INSERT INTO users (username, password, role) VALUES (:username, :password, :role)'
		);
		$statement->execute([
			'username' => $username,
			'password' => password_hash($password, PASSWORD_DEFAULT),
			'role' => $role,
		]);

		return (int) $this->db->lastInsertId();
	}

	/** Authenticate credentials; returns a user record without its password hash. */
	public function authenticate(string $username, string $password): ?array
	{
		$statement = $this->db->prepare(
			'SELECT id, username, password, role FROM users WHERE username = :username LIMIT 1'
		);
		$statement->execute(['username' => trim($username)]);
		$user = $statement->fetch(PDO::FETCH_ASSOC);

		if (!$user || !password_verify($password, $user['password'])) {
			return null;
		}
		if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
			$this->updatePassword((int) $user['id'], $password);
		}

		unset($user['password']);
		return $user;
	}

	public function findById(int $id): ?array
	{
		$statement = $this->db->prepare(
			'SELECT id, username, role FROM users WHERE id = :id LIMIT 1'
		);
		$statement->execute(['id' => $id]);
		$user = $statement->fetch(PDO::FETCH_ASSOC);

		return $user ?: null;
	}

	public function updateRole(int $id, string $role): bool
	{
		$this->validateRole($role);
		$statement = $this->db->prepare('UPDATE users SET role = :role WHERE id = :id');
		$statement->execute(['role' => $role, 'id' => $id]);
		return $statement->rowCount() > 0;
	}

	public function updatePassword(int $id, string $password): bool
	{
		if ($password === '') {
			throw new InvalidArgumentException('Password is required.');
		}
		$statement = $this->db->prepare('UPDATE users SET password = :password WHERE id = :id');
		$statement->execute([
			'password' => password_hash($password, PASSWORD_DEFAULT),
			'id' => $id,
		]);
		return $statement->rowCount() > 0;
	}

	public function delete(int $id): bool
	{
		$statement = $this->db->prepare('DELETE FROM users WHERE id = :id');
		$statement->execute(['id' => $id]);
		return $statement->rowCount() > 0;
	}

	public function hasPermission(string $role, string $permission): bool
	{
		return in_array($permission, self::ROLE_PERMISSIONS[$role] ?? [], true);
	}

	private function validateRole(string $role): void
	{
		if (!array_key_exists($role, self::ROLE_PERMISSIONS)) {
			throw new InvalidArgumentException('Unsupported user role.');
		}
	}
}