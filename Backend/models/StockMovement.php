<?php
declare(strict_types=1);

/**
 * Represents a stock movement in the inventory system.
 */
class StockMovement implements JsonSerializable
{
    private ?int $id = null;
    private ?int $inventoryId = null;
    private ?int $quantity = null;
    private ?string $movementType = null;
    private ?string $movementDate = null;

    public function __construct(
        ?int $id = null,
        ?int $inventoryId = null,
        ?int $quantity = null,
        ?string $movementType = null,
        ?string $movementDate = null
    ) {
        $this->setId($id);
        $this->setInventoryId($inventoryId);
        $this->setQuantity($quantity);
        $this->setMovementType($movementType);
        $this->setMovementDate($movementDate);
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'inventoryId' => $this->inventoryId,
            'quantity' => $this->quantity,
            'movementType' => $this->movementType,
            'movementDate' => $this->movementDate,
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

    public function getInventoryId(): ?int
    {
        return $this->inventoryId;
    }

    public function setInventoryId(?int $inventoryId): void
    {
        $this->inventoryId = $inventoryId !== null && $inventoryId > 0 ? $inventoryId : null;
    }

    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    public function setQuantity(?int $quantity): void
    {
        $this->quantity = $quantity !== null && $quantity > 0 ? $quantity : null;
    }

    public function getMovementType(): ?string
    {
        return $this->movementType;
    }

    public function setMovementType(?string $movementType): void
    {
        $movementType = $movementType !== null ? trim($movementType) : null;
        $this->movementType = $movementType !== null && $movementType !== '' ? $movementType : null;
    }

    public function getMovementDate(): ?string
    {
        return $this->movementDate;
    }

    public function setMovementDate(?string $movementDate): void
    {
        $movementDate = $movementDate !== null ? trim($movementDate) : null;
        $this->movementDate = $movementDate !== null && $movementDate !== '' ? $movementDate : null;
    }
}
