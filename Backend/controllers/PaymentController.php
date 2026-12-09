<!-- Controller for handling payment-related actions.
     File: Backend/controllers/PaymentController.php
 -->
<?php
// Controller for handling payment-related actions.
declare(strict_types=1);

class PaymentController
{
    public function index(): array
    {
        // Retrieve all payments.
        return [];
    }

    public function show(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Payment ID must be a positive integer.');
        }

        // Retrieve a payment by ID.
        return null;
    }

    public function store(array $data): array
    {
        $this->validateRequiredFields($data, ['order_id', 'amount']);

        // Create and return the new payment.
        return $data;
    }

    public function update(int $id, array $data): array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Payment ID must be a positive integer.');
        }

        if ($data === []) {
            throw new InvalidArgumentException('At least one payment field must be provided.');
        }

        // Update and return the payment.
        return $data;
    }

    public function destroy(int $id): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Payment ID must be a positive integer.');
        }

        // Delete the payment by ID.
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

