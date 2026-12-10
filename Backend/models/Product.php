<?php
/**
 * Represents a product record.
 */
class Product
{
    private ?int $id;
    private ?string $name;
    private ?float $price;
    private ?string $description;
    private ?int $stock;

    public function __construct(
        ?int $id = null,
        ?string $name = null,
        ?float $price = null,
        ?string $description = null,
        ?int $stock = null
    ) {
        $this->setId($id);
        $this->setName($name);
        $this->setPrice($price);
        $this->setDescription($description);
        $this->setStock($stock);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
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
                throw new InvalidArgumentException('Product name cannot be empty.');
            }
        }

        $this->name = $name;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(?float $price): void
    {
        if ($price !== null && $price < 0) {
            throw new InvalidArgumentException('Product price cannot be negative.');
        }

        $this->price = $price;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description !== null ? trim($description) : null;
    }

    public function getStock(): ?int
    {
        return $this->stock;
    }

    public function setStock(?int $stock): void
    {
        if ($stock !== null && $stock < 0) {
            throw new InvalidArgumentException('Product stock cannot be negative.');
        }

        $this->stock = $stock;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => $this->price,
            'description' => $this->description,
            'stock' => $this->stock,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['id']) ? (int) $data['id'] : null,
            isset($data['name']) ? (string) $data['name'] : null,
            isset($data['price']) ? (float) $data['price'] : null,
            isset($data['description']) ? (string) $data['description'] : null,
            isset($data['stock']) ? (int) $data['stock'] : null
        );
    }
}
