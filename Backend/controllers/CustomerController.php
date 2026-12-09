<!-- Controller for handling customer-related actions.
     File: Backend/controllers/CustomerController.php
 -->
     
<?php
// Controller for handling customer-related actions.
declare(strict_types=1);

class CustomerController
{
    public function index(): array
    {
        // Retrieve all customers.
        return [];
    }

    public function show(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Customer ID must be a positive integer.');
        }

        // Retrieve a customer by ID.
        return null;
    }

    public function store(array $data): array
    {
        $this->validateRequiredFields($data, ['name', 'email', 'phone']);

        // Create and return the new customer.
        return $data;
    }

    public function update(int $id, array $data): array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Customer ID must be a positive integer.');
        }

        if ($data === []) {
            throw new InvalidArgumentException('At least one customer field must be provided.');
        }

        // Update and return the customer.
        return $data;
    }

    public function destroy(int $id): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Customer ID must be a positive integer.');
        }

        // Delete the customer by ID.
        return true;
    }

    private function validateRequiredFields(array $data, array $requiredFields): void
    {
        foreach ($requiredFields as $field) {
            if (!array_key_exists($field, $data) || trim((string) $data[$field]) === '') {
                throw new InvalidArgumentException(sprintf('The "%s" field is required.', $field));
            }
        }
    }
}
