<?php
/**
 * Represents a supplier record.
 */
class Supplier implements JsonSerializable
{
    private ?int $id;
    private ?string $name;
    private ?string $contactInfo;

    public function __construct(?int $id = null, ?string $name = null, ?string $contactInfo = null)
    {
        $this->setId($id);
        $this->setName($name);
        $this->setContactInfo($contactInfo);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        if ($id !== null && $id < 1) {
            throw new InvalidArgumentException('Supplier ID must be a positive integer.');
        }

        $this->id = $id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        if ($name !== null) {
            $name = trim($name);
            if ($name === '') {
                throw new InvalidArgumentException('Supplier name cannot be empty.');
            }
        }

        $this->name = $name;
    }

    public function getContactInfo(): ?string
    {
        return $this->contactInfo;
    }

    public function setContactInfo(?string $contactInfo): void
    {
        if ($contactInfo !== null) {
            $contactInfo = trim($contactInfo);
            $contactInfo = $contactInfo === '' ? null : $contactInfo;
        }

        $this->contactInfo = $contactInfo;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'contactInfo' => $this->contactInfo,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    public static function fromArray(array $data): self
    {
        $id = array_key_exists('id', $data) ? $data['id'] : ($data['supplier_id'] ?? null);
        $name = array_key_exists('name', $data) ? $data['name'] : ($data['supplier_name'] ?? null);
        $contactInfo = array_key_exists('contactInfo', $data)
            ? $data['contactInfo']
            : ($data['contact_info'] ?? null);

        return new self(
            $id === null || $id === '' ? null : (int) $id,
            $name === null ? null : (string) $name,
            $contactInfo === null ? null : (string) $contactInfo
        );
    }
}