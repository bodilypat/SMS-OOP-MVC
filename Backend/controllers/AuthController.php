<!-- Controller for handling authentication-related actions.
     File: Backend/controllers/AuthController.php
 -->
     
<?php
// Controller for handling authentication-related actions.
declare(strict_types=1);

class AuthController
{
    public function login(array $credentials): bool
    {
        $this->validateRequiredFields($credentials, ['email', 'password']);

        if (filter_var($credentials['email'], FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('The "email" field must be a valid email address.');
        }

        // Perform login logic here.
        return true;
    }

    public function logout(): bool
    {
        // Perform logout logic here.
        return true;
    }

    private function validateRequiredFields(array $data, array $requiredFields): void
    {
        foreach ($requiredFields as $field) {
            if (!array_key_exists($field, $data) || !is_string($data[$field]) || trim($data[$field]) === '') {
                throw new InvalidArgumentException(sprintf('The "%s" field is required.', $field));
            }
        }
    }
}

