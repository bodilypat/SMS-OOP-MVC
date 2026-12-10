<?php

class Employee
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT id, name, email, phone, role, salary, hire_date
             FROM employees
             ORDER BY id DESC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, email, phone, role, salary, hire_date
             FROM employees
             WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);

        $employee = $stmt->fetch(PDO::FETCH_ASSOC);
        return $employee ?: null;
    }

    public function getByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, email, phone, role, salary, hire_date
             FROM employees
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => trim($email)]);

        $employee = $stmt->fetch(PDO::FETCH_ASSOC);
        return $employee ?: null;
    }

    public function create(array $data): int
    {
        $employee = $this->validateAndNormalize($data);

        $stmt = $this->db->prepare(
            'INSERT INTO employees (name, email, phone, role, salary, hire_date)
             VALUES (:name, :email, :phone, :role, :salary, :hire_date)'
        );
        $stmt->execute($employee);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $employee = $this->validateAndNormalize($data);

        $stmt = $this->db->prepare(
            'UPDATE employees
             SET name = :name, email = :email, phone = :phone, role = :role,
                 salary = :salary, hire_date = :hire_date
             WHERE id = :id'
        );

        $employee['id'] = $id;
        $stmt->execute($employee);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM employees WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    private function validateAndNormalize(array $data): array
    {
        $name = trim((string) ($data['name'] ?? ''));
        $email = strtolower(trim((string) ($data['email'] ?? '')));

        if ($name === '') {
            throw new InvalidArgumentException('Employee name is required.');
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('A valid employee email is required.');
        }

        $salary = $data['salary'] ?? null;
        if ($salary !== null && $salary !== '') {
            if (!is_numeric($salary) || (float) $salary < 0) {
                throw new InvalidArgumentException('Salary must be a non-negative number.');
            }
            $salary = (float) $salary;
        } else {
            $salary = null;
        }

        return [
            'name' => $name,
            'email' => $email,
            'phone' => $this->nullableString($data['phone'] ?? null),
            'role' => $this->nullableString($data['role'] ?? null),
            'salary' => $salary,
            'hire_date' => $this->nullableString($data['hire_date'] ?? null),
        ];
    }

    private function nullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);
        return $value === '' ? null : $value;
    }
}