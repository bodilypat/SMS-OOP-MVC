<?php

/**
 * Employee management and user account permissions.
 * Expected tables:
 * employees(id, name, position, salary, created_at)
 * users(id, username, password, role)
 */
class EmployeeService
{
  private PDO $db;

  private const PERMISSIONS = [
    'admin' => ['employees.read', 'employees.manage', 'sales.read', 'sales.manage', 'users.manage'],
    'manager' => ['employees.read', 'employees.manage', 'sales.read', 'sales.manage'],
    'sales' => ['employees.read', 'sales.read', 'sales.manage'],
    'employee' => ['employees.read', 'sales.read'],
  ];

  public function __construct(PDO $db)
  {
    $this->db = $db;
    $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  }

  public function getAllEmployees(): array
  {
    $statement = $this->db->query(
      'SELECT id, name, position, salary, created_at FROM employees ORDER BY id DESC'
    );
    return $statement->fetchAll(PDO::FETCH_ASSOC);
  }

  public function getEmployee(int $id): ?array
  {
    $statement = $this->db->prepare(
      'SELECT id, name, position, salary, created_at FROM employees WHERE id = :id'
    );
    $statement->execute(['id' => $id]);
    $employee = $statement->fetch(PDO::FETCH_ASSOC);
    return $employee ?: null;
  }

  public function createEmployee(string $name, string $position, float $salary): int
  {
    $statement = $this->db->prepare(
      'INSERT INTO employees (name, position, salary) VALUES (:name, :position, :salary)'
    );
    $statement->execute([
      'name' => trim($name),
      'position' => trim($position),
      'salary' => $salary,
    ]);
    return (int) $this->db->lastInsertId();
  }

  public function updateEmployee(int $id, string $name, string $position, float $salary): bool
  {
    $statement = $this->db->prepare(
      'UPDATE employees SET name = :name, position = :position, salary = :salary WHERE id = :id'
    );
    $statement->execute([
      'id' => $id,
      'name' => trim($name),
      'position' => trim($position),
      'salary' => $salary,
    ]);
    return $statement->rowCount() > 0;
  }

  public function deleteEmployee(int $id): bool
  {
    $statement = $this->db->prepare('DELETE FROM employees WHERE id = :id');
    $statement->execute(['id' => $id]);
    return $statement->rowCount() > 0;
  }

  public function createUserAccount(string $username, string $password, string $role = 'employee'): int
  {
    $username = trim($username);
    if ($username === '' || $password === '') {
      throw new InvalidArgumentException('Username and password are required.');
    }
    if (!isset(self::PERMISSIONS[$role])) {
      throw new InvalidArgumentException('Invalid user role.');
    }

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

    unset($user['password']);
    $user['permissions'] = $this->getPermissions($user['role']);
    return $user;
  }

  public function getPermissions(string $role): array
  {
    return self::PERMISSIONS[$role] ?? [];
  }

  public function hasPermission(string $role, string $permission): bool
  {
    return in_array($permission, $this->getPermissions($role), true);
  }
}
  