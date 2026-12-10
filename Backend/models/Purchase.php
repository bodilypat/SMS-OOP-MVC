<?php
/**
 * Represents a purchase record.
 */
class Purchase implements JsonSerializable
{
    private ?int $id = null;
    private ?int $supplierId = null;
    private ?string $supplierName = null;
    private ?float $totalAmount = null;
    private ?string $purchaseDate = null;
    private array $items = [];

    public function __construct(
        ?int $id = null,
        ?int $supplierId = null,
        ?float $totalAmount = null,
        ?string $purchaseDate = null,
        ?string $supplierName = null,
        array $items = []
    ) {
        $this->setId($id);
        $this->setSupplierId($supplierId);
        $this->setTotalAmount($totalAmount);
        $this->setPurchaseDate($purchaseDate);
        $this->setSupplierName($supplierName);
        $this->setItems($items);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getSupplierId(): ?int
    {
        return $this->supplierId;
    }

    public function setSupplierId(?int $supplierId): void
    {
        $this->supplierId = $supplierId;
    }

    public function getSupplierName(): ?string
    {
        return $this->supplierName;
    }

    public function setSupplierName(?string $supplierName): void
    {
        $this->supplierName = $supplierName !== null && $supplierName !== ''
            ? trim($supplierName)
            : null;
    }

    public function getTotalAmount(): ?float
    {
        return $this->totalAmount;
    }

    public function setTotalAmount(?float $totalAmount): void
    {
        $this->totalAmount = $totalAmount !== null && $totalAmount >= 0
            ? $totalAmount
            : null;
    }

    public function getPurchaseDate(): ?string
    {
        return $this->purchaseDate;
    }

    public function setPurchaseDate(?string $purchaseDate): void
    {
        $this->purchaseDate = $purchaseDate !== null && $purchaseDate !== ''
            ? trim($purchaseDate)
            : null;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function setItems(array $items): void
    {
        $this->items = array_values($items);
    }

    public function addItem(array $item): void
    {
        $this->items[] = $item;
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'supplierId' => $this->supplierId,
            'supplierName' => $this->supplierName,
            'totalAmount' => $this->totalAmount,
            'purchaseDate' => $this->purchaseDate,
            'items' => $this->items
        ];
    }
}
