<!-- Controller for handling purchase-related actions.
     File: Backend/controllers/PurchaseController.php
 -->
<?php
// Controller for handling purchase-related actions.
declare(strict_types=1);

class PurchaseController
{
    public function index(): array
    {
        // Retrieve all purchases.
        return [];
    }

    public function show(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Purchase ID must be a positive integer.');
        }

        // Retrieve a purchase by ID.
        return null;
    }

    public function store(array $data): array
    {
        $this->validateRequiredFields($data, ['product_id', 'quantity']);

        // Create and return the new purchase.
        return $data;
    }

    public function update(int $id, array $data): array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Purchase ID must be a positive integer.');
        }

        if ($data === []) {
            throw new InvalidArgumentException('At least one purchase field must be provided.');
        }

        // Update and return the purchase.
        return $data;
    }

    public function destroy(int $id): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Purchase ID must be a positive integer.');
        }

        // Delete the purchase by ID.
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

