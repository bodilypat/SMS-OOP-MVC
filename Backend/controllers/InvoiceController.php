<!-- Controller for handling invoice-related actions.
     File: Backend/controllers/InvoiceController.php
 -->
<?php
// Controller for handling invoice-related actions.
declare(strict_types=1);

class InvoiceController
{
    public function index(): array
    {
        // Retrieve all invoices.
        return [];
    }

    public function show(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Invoice ID must be a positive integer.');
        }

        // Retrieve an invoice by ID.
        return null;
    }

    public function store(array $data): array
    {
        $this->validateRequiredFields($data, ['order_id', 'amount']);

        // Create and return the new invoice.
        return $data;
    }

    public function update(int $id, array $data): array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Invoice ID must be a positive integer.');
        }

        if ($data === []) {
            throw new InvalidArgumentException('At least one invoice field must be provided.');
        }

        // Update and return the invoice.
        return $data;
    }

    public function destroy(int $id): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Invoice ID must be a positive integer.');
        }

        // Delete the invoice by ID.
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

