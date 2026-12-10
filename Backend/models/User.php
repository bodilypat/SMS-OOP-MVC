<?php

/**
 * Creates and authenticates Sales Management System user accounts.
 * Passwords are stored as hashes; never store or return plaintext passwords.
 */
class User
{
  private PDO $db;

  private const ROLES = ['admin', 'manager', 'sales'];

  public function __construct(PDO $db)
  {
    $this->db = $db;
  }

  /**
   * Create an account and return its database ID.
   * The users table should enforce a unique constraint on username.
   */
  public function create(string $username, string $password, string $email, string $role): int
  {
    $username = trim($username);
    $email = trim($email);

    if ($username === '' || strlen($username) > 100) {
      throw new InvalidArgumentException('Username is required and must be at most 100 characters.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      throw new InvalidArgumentException('A valid email address is required.');
    }
    if (strlen($password) < 8) {
      throw new InvalidArgumentException('Password must be at least 8 characters long.');
    }
    if (!in_array($role, self::ROLES, true)) {
      throw new InvalidArgumentException('Role must be admin, manager, or sales.');
    }

    $statement = $this->db->prepare(
      'INSERT INTO users (username, password, email, role) VALUES (:username, :password, :email, :role)'
    );
    $statement->execute([
      ':username' => $username,
      ':password' => password_hash($password, PASSWORD_DEFAULT),
      ':email' => $email,
      ':role' => $role,
    ]);

    return (int) $this->db->lastInsertId();
  }

  /** Authenticate credentials and return account details without the password hash. */
  public function authenticate(string $username, string $password): ?array
  {
    $statement = $this->db->prepare(
      'SELECT id, username, password, email, role FROM users WHERE username = :username LIMIT 1'
    );
    $statement->execute([':username' => trim($username)]);
    $user = $statement->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password'])) {
      return null;
    }

    if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
      $update = $this->db->prepare('UPDATE users SET password = :password WHERE id = :id');
      $update->execute([
        ':password' => password_hash($password, PASSWORD_DEFAULT),
        ':id' => $user['id'],
      ]);
    }

    unset($user['password']);
    return $user;
  }

  /** Return the supported account roles. */
  public static function roles(): array
  {
    return self::ROLES;
  }
}