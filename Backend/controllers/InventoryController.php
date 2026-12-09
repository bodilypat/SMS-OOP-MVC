<!-- Controller for handling inventory-related actions.
     File: Backend/controllers/InventoryController.php
 -->
     
<?php

declare(strict_types=1);

/**
 * Handles inventory-related operations and input validation.
 */
class InventoryController
{
    private const ALLOWED_FIELDS = ['name', 'quantity'];

    public function index(): array
    {
        // Retrieve all inventory items.
        return [];
    }

    public function show(int $id): ?array
    {
        $this->validateId($id);

        // Retrieve an inventory item by ID.
        return null;
    }

    public function store(array $data): array
    {
        $this->validateRequiredFields($data, self::ALLOWED_FIELDS);
        $this->validateAllowedFields($data);
        $this->validateInventoryData($data);

        // Create and return the normalized inventory item.
        return $this->normalizeInventoryData($data);
    }

    public function update(int $id, array $data): array
    {
        $this->validateId($id);

        if ($data === []) {
            throw new InvalidArgumentException('At least one inventory field must be provided.');
        }

        $this->validateAllowedFields($data);
        $this->validateInventoryData($data);

        // Update and return the inventory item.
        return $this->normalizeInventoryData($data);
    }

    public function destroy(int $id): bool
    {
        $this->validateId($id);

        // Delete the inventory item by ID.
        return true;
    }

    private function validateId(int $id): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Inventory item ID must be a positive integer.');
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

    private function validateAllowedFields(array $data): void
    {
        $unknownFields = array_diff(array_keys($data), self::ALLOWED_FIELDS);

        if ($unknownFields !== []) {
            throw new InvalidArgumentException(
                sprintf('Unknown inventory field: %s.', reset($unknownFields))
            );
        }
    }

    private function validateInventoryData(array $data): void
    {
        if (array_key_exists('name', $data)) {
            if (!is_string($data['name']) && !is_numeric($data['name'])) {
                throw new InvalidArgumentException('The "name" field must be a string.');
            }

            $name = trim((string) $data['name']);

            if ($name === '') {
                throw new InvalidArgumentException('The "name" field must not be empty.');
            }

            $nameLength = function_exists('mb_strlen') ? mb_strlen($name) : strlen($name);
            if ($nameLength > 255) {
                throw new InvalidArgumentException('The "name" field must not exceed 255 characters.');
            }
        }

        if (array_key_exists('quantity', $data)) {
            $quantity = $data['quantity'];

            if (is_int($quantity)) {
                $isValid = $quantity >= 0;
            } elseif (is_string($quantity)) {
                $quantity = trim($quantity);
                $isValid = $quantity !== '' && ctype_digit($quantity);
            } else {
                $isValid = false;
            }

            if (!$isValid) {
                throw new InvalidArgumentException(
                    'The "quantity" field must be a non-negative integer.'
                );
            }
        }
    }

    private function normalizeInventoryData(array $data): array
    {
        if (array_key_exists('name', $data)) {
            $data['name'] = trim((string) $data['name']);
        }

        if (array_key_exists('quantity', $data)) {
            $data['quantity'] = (int) trim((string) $data['quantity']);
        }

        return $data;
    }
}

