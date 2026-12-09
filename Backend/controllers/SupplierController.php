<!-- Controller for handling supplier-related actions.
     File: Backend/controllers/SupplierController.php
 -->
     
<?php
// Controller for handling supplier-related actions.
declare(strict_types=1);

class SupplierController
{
    public function index(): array
    {
        // Retrieve all suppliers.
        return [];
    }

    public function show(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Supplier ID must be a positive integer.');
        }

        // Retrieve a supplier by ID.
        return null;
    }

    public function store(array $data): array
    {
        $this->validateRequiredFields($data, ['name', 'contact']);

        return $this->normalizeTextFields($data, ['name', 'contact']);
    }

    public function update(int $id, array $data): array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Supplier ID must be a positive integer.');
        }

        if ($data === []) {
            throw new InvalidArgumentException('At least one supplier field must be provided.');
        }

        return $this->normalizeTextFields($data, ['name', 'contact']);
    }

    public function destroy(int $id): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Supplier ID must be a positive integer.');
        }

        // Delete the supplier by ID.
        return true;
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

    private function normalizeTextFields(array $data, array $fields): array
    {
        foreach ($fields as $field) {
            if (!array_key_exists($field, $data)) {
                continue;
            }

            if (!is_string($data[$field]) || trim($data[$field]) === '') {
                throw new InvalidArgumentException(sprintf('The "%s" field must be a non-empty string.', $field));
            }

            $data[$field] = trim($data[$field]);
        }

        return $data;
    }
}
