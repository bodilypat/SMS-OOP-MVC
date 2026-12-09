<!-- Controller for handling sales-related actions.
     File: Backend/controllers/SalesController.php
 -->
     
<?php
// Controller for handling sales-related actions.
declare(strict_types=1);

class SalesController
{
    public function index(): array
    {
        // Retrieve all sales.
        return [];
    }

    public function show(int $id): ?array
    {
        $this->validateId($id);

        // Retrieve a sale by ID.
        return null;
    }

    public function store(array $data): array
    {
        $this->validateRequiredFields($data, ['product_id', 'quantity', 'total']);
        $this->validateSaleData($data);

        // Create and return the new sale.
        return $data;
    }

    public function update(int $id, array $data): array
    {
        $this->validateId($id);

        if ($data === []) {
            throw new InvalidArgumentException('At least one sale field must be provided.');
        }

        $allowedFields = ['product_id', 'quantity', 'total'];
        $unknownFields = array_diff(array_keys($data), $allowedFields);

        if ($unknownFields !== []) {
            throw new InvalidArgumentException(sprintf('Unknown sale field: "%s".', reset($unknownFields)));
        }

        $this->validateSaleData($data, false);

        // Update and return the sale.
        return $data;
    }

    public function destroy(int $id): bool
    {
        $this->validateId($id);

        // Delete the sale by ID.
        return true;
    }

    private function validateId(int $id): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Sale ID must be a positive integer.');
        }
    }

    private function validateRequiredFields(array $data, array $requiredFields): void
    {
        foreach ($requiredFields as $field) {
            if (!array_key_exists($field, $data) || trim((string) $data[$field]) === '') {
                throw new InvalidArgumentException(sprintf('The "%s" field is required.', $field));
            }
        }
    }

    private function validateSaleData(array $data, bool $requireAll = true): void
    {
        if ($requireAll) {
            $this->validateRequiredFields($data, ['product_id', 'quantity', 'total']);
        }

        foreach (['product_id', 'quantity'] as $field) {
            if (array_key_exists($field, $data)
                && (!is_numeric($data[$field]) || (int) $data[$field] != $data[$field] || (int) $data[$field] <= 0)
            ) {
                throw new InvalidArgumentException(sprintf('The "%s" field must be a positive integer.', $field));
            }
        }

        if (array_key_exists('total', $data)
            && (!is_numeric($data['total']) || (float) $data['total'] < 0)
        ) {
            throw new InvalidArgumentException('The "total" field must be a non-negative number.');
        }
    }
}
