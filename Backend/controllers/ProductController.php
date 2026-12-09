<!-- Controller for handling product-related actions.
     File: Backend/controllers/ProductController.php
 -->
     
<?php
// Controller for handling product-related actions.
declare(strict_types=1);

class ProductController
{
    public function index(): array
    {
        // Retrieve all products.
        return [];
    }

    public function show(int $id): ?array
    {
        $this->validateProductId($id);

        // Retrieve a product by ID.
        return null;
    }

    public function store(array $data): array
    {
        $this->validateRequiredFields($data, ['name', 'price', 'category_id']);
        $this->validateProductData($data);

        // Create and return the new product.
        return $data;
    }

    public function update(int $id, array $data): array
    {
        $this->validateProductId($id);

        if ($data === []) {
            throw new InvalidArgumentException('At least one product field must be provided.');
        }

        $allowedFields = ['name', 'price', 'category_id'];
        $unknownFields = array_diff(array_keys($data), $allowedFields);

        if ($unknownFields !== []) {
            throw new InvalidArgumentException(sprintf(
                'Unsupported product field: "%s".',
                (string) reset($unknownFields)
            ));
        }

        $this->validateProductData($data);

        // Update and return the product.
        return $data;
    }

    public function destroy(int $id): bool
    {
        $this->validateProductId($id);

        // Delete the product by ID.
        return true;
    }

    private function validateProductId(int $id): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Product ID must be a positive integer.');
        }
    }

    private function validateRequiredFields(array $data, array $requiredFields): void
    {
        foreach ($requiredFields as $field) {
            if (!array_key_exists($field, $data)) {
                throw new InvalidArgumentException(sprintf('The "%s" field is required.', $field));
            }

            if (!is_scalar($data[$field]) || trim((string) $data[$field]) === '') {
                throw new InvalidArgumentException(sprintf('The "%s" field is required.', $field));
            }
        }
    }

    private function validateProductData(array $data): void
    {
        if (array_key_exists('name', $data)) {
            if (!is_string($data['name']) || trim($data['name']) === '') {
                throw new InvalidArgumentException('The "name" field must be a non-empty string.');
            }
        }

        if (array_key_exists('price', $data)) {
            if (!is_int($data['price']) && !is_float($data['price']) &&
                !(is_string($data['price']) && is_numeric($data['price']))) {
                throw new InvalidArgumentException('The "price" field must be numeric.');
            }

            if ((float) $data['price'] < 0) {
                throw new InvalidArgumentException('The "price" field cannot be negative.');
            }
        }

        if (array_key_exists('category_id', $data)) {
            $categoryId = $data['category_id'];

            if ((!is_int($categoryId) && !(is_string($categoryId) && preg_match('/^\d+$/', $categoryId)))
                || (int) $categoryId <= 0) {
                throw new InvalidArgumentException('The "category_id" field must be a positive integer.');
            }
        }
    }
}
