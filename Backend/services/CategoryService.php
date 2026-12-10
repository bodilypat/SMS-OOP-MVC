<?php
declare(strict_types=1);

/**
 * Category management service.
 * Expects a `categories` table with columns: id, name, description.
 */
class CategoryService
{
    public function __construct(private PDO $db)
    {
    }

    /** @return array<int, array<string, mixed>> */
    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT id, name, description FROM categories ORDER BY name ASC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array<string, mixed>|null */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, description FROM categories WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $category = $stmt->fetch(PDO::FETCH_ASSOC);

        return $category === false ? null : $category;
    }

    public function create(string $name, ?string $description = null): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO categories (name, description) VALUES (:name, :description)'
        );
        $stmt->execute([
            'name' => $this->validatedName($name),
            'description' => $this->normalizeDescription($description),
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $name, ?string $description = null): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE categories SET name = :name, description = :description WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'name' => $this->validatedName($name),
            'description' => $this->normalizeDescription($description),
        ]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    private function validatedName(string $name): string
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Category name is required.');
        }

        return $name;
    }

    private function normalizeDescription(?string $description): ?string
    {
        if ($description === null) {
            return null;
        }

        $description = trim($description);
        return $description === '' ? null : $description;
    }
}
