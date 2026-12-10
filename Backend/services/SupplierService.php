<!-- Supplier service for managing supplier records.
     Expects a `suppliers` table with columns: id, name, contact_info.
 -->

<?php
declare(strict_types=1);

/**
 * Handles supplier records in the suppliers table.
 */
class SupplierService
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** @return array<int, array<string, mixed>> */
    public function getAll(): array
    {
        $statement = $this->db->query(
            'SELECT id, name, contact_info FROM suppliers ORDER BY name'
        );

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array<string, mixed>|null */
    public function getById(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, name, contact_info FROM suppliers WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $supplier = $statement->fetch(PDO::FETCH_ASSOC);

        return $supplier === false ? null : $supplier;
    }

    public function create(string $name, string $contactInfo): int
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Supplier name is required.');
        }

        $statement = $this->db->prepare(
            'INSERT INTO suppliers (name, contact_info) VALUES (:name, :contact_info)'
        );
        $statement->execute([
            'name' => $name,
            'contact_info' => trim($contactInfo),
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $name, string $contactInfo): bool
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Supplier name is required.');
        }

        $statement = $this->db->prepare(
            'UPDATE suppliers SET name = :name, contact_info = :contact_info WHERE id = :id'
        );

        return $statement->execute([
            'id' => $id,
            'name' => $name,
            'contact_info' => trim($contactInfo),
        ]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM suppliers WHERE id = :id');

        return $statement->execute(['id' => $id]);
    }
}