<?php

/** Represents an inventory item in the store. */
class Inventory implements JsonSerializable
{
    private ?int $id = null;
    private ?string $name = null;
    private ?int $quantity = null;
    private ?float $unitPrice = null;

    public function __construct(
        ?int $id = null,
        ?string $name = null,
        ?int $quantity = null,
        ?float $unitPrice = null
    ) {
        $this->setId($id);
        $this->setName($name);
        $this->setQuantity($quantity);
        $this->setUnitPrice($unitPrice);
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'quantity' => $this->quantity,
            'unitPrice' => $this->unitPrice,
        ];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id !== null && $id > 0 ? $id : null;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $name = $name !== null ? trim($name) : null;
        $this->name = $name !== null && $name !== '' ? $name : null;
    }

    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    public function setQuantity(?int $quantity): void
    {
        $this->quantity = $quantity !== null && $quantity >= 0 ? $quantity : null;
    }

    public function increaseQuantity(int $amount): void
    {
        if ($amount < 0) {
            throw new InvalidArgumentException('Quantity increase must not be negative.');
        }

        $this->setQuantity(($this->quantity ?? 0) + $amount);
    }

    public function decreaseQuantity(int $amount): bool
    {
        if ($amount < 0) {
            throw new InvalidArgumentException('Quantity decrease must not be negative.');
        }

        $currentQuantity = $this->quantity ?? 0;
        if ($amount > $currentQuantity) {
            return false;
        }

        $this->setQuantity($currentQuantity - $amount);
        return true;
    }

    public function isInStock(): bool
    {
        return $this->quantity !== null && $this->quantity > 0;
    }

    public function getUnitPrice(): ?float
    {
        return $this->unitPrice;
    }

    public function setUnitPrice(?float $unitPrice): void
    {
        $this->unitPrice = $unitPrice !== null && $unitPrice >= 0 ? $unitPrice : null;
    }
}
