<!-- /**
 * Authentication service for managing user registration, login, logout, and password changes.
 * Expects a database table `users` with columns: id, name, email, password_hash.
 * File: Backend/services/AuthService.php
 */
 -->
<?php
declare(strict_types=1);

/** Authentication service. Expects users(id, name, email, password_hash). */
class AuthService
{
    public function __construct(private PDO $pdo)
    {
    }

    /** Create an account and return its public profile. */
    public function register(string $name, string $email, string $password): array
    {
        $name = trim($name);
        $email = strtolower(trim($email));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('A name and valid email address are required.');
        }
        $this->validatePassword($password);

        $statement = $this->pdo->prepare(
            'INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)'
        );
        $statement->execute([
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return ['id' => (int) $this->pdo->lastInsertId(), 'name' => $name, 'email' => $email];
    }

    /** Authenticate a user and establish a session; null means invalid credentials. */
    public function login(string $email, string $password): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name, email, password_hash FROM users WHERE email = :email LIMIT 1'
        );
        $statement->execute(['email' => strtolower(trim($email))]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return null;
        }

        $this->startSession();
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
        ];

        return $_SESSION['user'];
    }

    /** Clear and destroy the current session. */
    public function logout(): void
    {
        $this->startSession();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $cookie = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $cookie['path'],
                'domain' => $cookie['domain'],
                'secure' => $cookie['secure'],
                'httponly' => $cookie['httponly'],
                'samesite' => $cookie['samesite'] ?? 'Lax',
            ]);
        }

        session_destroy();
    }

    /** Change a password only when the current password is correct. */
    public function changePassword(int $userId, string $currentPassword, string $newPassword): bool
    {
        $this->validatePassword($newPassword);
        $statement = $this->pdo->prepare('SELECT password_hash FROM users WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $userId]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
            return false;
        }

        $update = $this->pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
        return $update->execute([
            'hash' => password_hash($newPassword, PASSWORD_DEFAULT),
            'id' => $userId,
        ]);
    }

    /** Get the logged-in user's public profile, if any. */
    public function currentUser(): ?array
    {
        $this->startSession();
        return $_SESSION['user'] ?? null;
    }

    private function validatePassword(string $password): void
    {
        if (strlen($password) < 8) {
            throw new InvalidArgumentException('Password must be at least 8 characters long.');
        }
    }

    private function startSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }
}