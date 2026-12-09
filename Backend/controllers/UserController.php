<!-- Controller for handling user-related actions (CRUD operations).
     File: Backend/controllers/UserController.php
 -->

<?php
declare(strict_types=1);

/** Handles user account creation and role management. */
class UserController
{
    private const ROLES = ['customer', 'staff', 'admin'];

    public function __construct(private PDO $db)
    {
    }

    /** Return all accounts; callers must be administrators. */
    public function index(string $actorRole): array
    {
        $this->requireAdmin($actorRole);
        $statement = $this->db->query(
            'SELECT id, name, email, role FROM users ORDER BY id'
        );

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Create an account, defaulting to the customer role. */
    public function create(array $data, string $actorRole = 'guest'): int
    {
        $name = trim((string) ($data['name'] ?? ''));
        $email = filter_var(trim((string) ($data['email'] ?? '')), FILTER_VALIDATE_EMAIL);
        $password = (string) ($data['password'] ?? '');

        if ($name === '' || $email === false || strlen($password) < 8) {
            throw new InvalidArgumentException('A name, valid email, and password of at least 8 characters are required.');
        }

        $role = 'customer';
        if ($actorRole === 'admin' && isset($data['role'])) {
            $role = (string) $data['role'];
        }
        $this->validateRole($role);

        $statement = $this->db->prepare(
            'INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)'
        );
        $statement->execute([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /** Change an account role; only administrators may assign roles. */
    public function updateRole(int $userId, string $role, string $actorRole): bool
    {
        $this->requireAdmin($actorRole);
        $this->validateRole($role);

        $statement = $this->db->prepare('UPDATE users SET role = :role WHERE id = :id');
        $statement->execute(['role' => $role, 'id' => $userId]);

        return $statement->rowCount() > 0;
    }

    /** Delete an account; only administrators may do so. */
    public function delete(int $userId, string $actorRole): bool
    {
        $this->requireAdmin($actorRole);
        $statement = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $statement->execute(['id' => $userId]);

        return $statement->rowCount() > 0;
    }

    private function validateRole(string $role): void
    {
        if (!in_array($role, self::ROLES, true)) {
            throw new InvalidArgumentException('Invalid user role.');
        }
    }

    private function requireAdmin(string $actorRole): void
    {
        if ($actorRole !== 'admin') {
            throw new RuntimeException('Administrator access required.');
        }
    }
}
