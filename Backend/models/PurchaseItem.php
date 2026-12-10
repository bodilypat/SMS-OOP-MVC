<?php

/** Represents an individual product line in a purchase. */
class PurchaseItem implements JsonSerializable
{
    private ?int $id = null;
    private ?int $purchaseId = null;
    private ?int $productId = null;
    private ?string $productName = null;
    private ?float $quantity = null;
    private ?float $unitPrice = null;

    public function __construct(
        ?int $id = null,
        ?int $purchaseId = null,
        ?int $productId = null,
        ?string $productName = null,
        ?float $quantity = null,
        ?float $unitPrice = null
    ) {
        $this->setId($id);
        $this->setPurchaseId($purchaseId);
        $this->setProductId($productId);
        $this->setProductName($productName);
        $this->setQuantity($quantity);
        $this->setUnitPrice($unitPrice);
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'purchaseId' => $this->purchaseId,
            'productId' => $this->productId,
            'productName' => $this->productName,
            'quantity' => $this->quantity,
            'unitPrice' => $this->unitPrice,
            'lineTotal' => $this->getLineTotal(),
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

    public function getPurchaseId(): ?int
    {
        return $this->purchaseId;
    }

    public function setPurchaseId(?int $purchaseId): void
    {
        $this->purchaseId = $purchaseId !== null && $purchaseId > 0
            ? $purchaseId
            : null;
    }

    public function getProductId(): ?int
    {
        return $this->productId;
    }

    public function setProductId(?int $productId): void
    {
        $this->productId = $productId !== null && $productId > 0
            ? $productId
            : null;
    }

    public function getProductName(): ?string
    {
        return $this->productName;
    }

    public function setProductName(?string $productName): void
    {
        $productName = $productName !== null ? trim($productName) : null;
        $this->productName = $productName !== null && $productName !== ''
            ? $productName
            : null;
    }

    public function getQuantity(): ?float
    {
        return $this->quantity;
    }

    public function setQuantity(?float $quantity): void
    {
        $this->quantity = $quantity !== null && $quantity > 0
            ? $quantity
            : null;
    }

    public function getUnitPrice(): ?float
    {
        return $this->unitPrice;
    }

    public function setUnitPrice(?float $unitPrice): void
    {
        $this->unitPrice = $unitPrice !== null && $unitPrice >= 0
            ? $unitPrice
            : null;
    }

    public function getLineTotal(): ?float
    {
        if ($this->quantity === null || $this->unitPrice === null) {
            return null;
        }

        return round($this->quantity * $this->unitPrice, 2);
    }
}
