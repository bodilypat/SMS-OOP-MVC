<!-- Controller for handling employee-related actions.
     File: Backend/controllers/EmployeesController.php
 -->

<?php

declare(strict_types=1);

/**
 * Controller for handling employee-related actions.
 */
class EmployeesController
{
    public function index(): array
    {
        // Retrieve all employees.
        return [];
    }

    public function show(int $id): ?array
    {
        $this->validateId($id);

        // Retrieve an employee by ID.
        return null;
    }

    public function store(array $data): array
    {
        $this->validateRequiredFields($data, ['name', 'email']);
        $this->validateName($data['name']);
        $this->validateEmail($data['email']);

        $data['name'] = trim((string) $data['name']);
        $data['email'] = trim((string) $data['email']);

        // Create and return the new employee.
        return $data;
    }

    public function update(int $id, array $data): array
    {
        $this->validateId($id);

        if ($data === []) {
            throw new InvalidArgumentException('At least one employee field must be provided.');
        }

        if (array_key_exists('name', $data)) {
            $this->validateName($data['name']);
            $data['name'] = trim((string) $data['name']);
        }

        if (array_key_exists('email', $data)) {
            $this->validateEmail($data['email']);
            $data['email'] = trim((string) $data['email']);
        }

        // Update and return the employee.
        return $data;
    }

    public function destroy(int $id): bool
    {
        $this->validateId($id);

        // Delete the employee by ID.
        return true;
    }

    private function validateId(int $id): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Employee ID must be a positive integer.');
        }
    }

    private function validateRequiredFields(array $data, array $requiredFields): void
    {
        foreach ($requiredFields as $field) {
            if (!array_key_exists($field, $data)
                || !is_string($data[$field])
                || trim($data[$field]) === '') {
                throw new InvalidArgumentException(sprintf('The "%s" field is required.', $field));
            }
        }
    }

    private function validateName(mixed $name): void
    {
        if (!is_string($name) || trim($name) === '') {
            throw new InvalidArgumentException('The "name" field must be a non-empty string.');
        }
    }

    private function validateEmail(mixed $email): void
    {
        if (!is_string($email) || !filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('The "email" field must contain a valid email address.');
        }
    }
}


