<!-- Controller for handling category-related actions.
     File: Backend/controllers/CategoryController.php
 -->
<?php
// Controller for handling category-related actions.
declare(strict_types=1);

class CategoryController
{
    public function index(): array
    {
        // Retrieve all categories.
        return [];
    }

    public function show(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Category ID must be a positive integer.');
        }

        // Retrieve a category by ID.
        return null;
    }

    public function store(array $data): array
    {
        $this->validateRequiredFields($data, ['name']);
        $this->validateFieldValues($data);
        $data['name'] = trim($data['name']);

        // Create and return the new category.
        return $data;
    }

    public function update(int $id, array $data): array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Category ID must be a positive integer.');
        }

        if ($data === []) {
            throw new InvalidArgumentException('At least one category field must be provided.');
        }

        $this->validateFieldValues($data);
        if (array_key_exists('name', $data)) {
            if (trim($data['name']) === '') {
                throw new InvalidArgumentException('The "name" field cannot be empty.');
            }
            $data['name'] = trim($data['name']);
        }

        // Update and return the category.
        return $data;
    }

    public function destroy(int $id): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Category ID must be a positive integer.');
        }

        // Delete the category by ID.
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

    private function validateFieldValues(array $data): void
    {
        foreach ($data as $field => $value) {
            if (!is_string($value) && $value !== null) {
                throw new InvalidArgumentException(sprintf('The "%s" field must be a string or null.', $field));
            }
        }
    }
}
