<?php
/**
 * Represents a sale record.
 */

class Sale implements JsonSerializable
{
    private ?int $id = null;
    private ?int $productId = null;
    private ?int $quantity = null;
    private ?float $totalPrice = null;
    private ?string $saleDate = null;

    public function __construct(?int $id = null, ?int $productId = null, ?int $quantity = null, ?float $totalPrice = null, ?string $saleDate = null)
    {
        $this->setId($id);
        $this->setProductId($productId);
        $this->setQuantity($quantity);
        $this->setTotalPrice($totalPrice);
        $this->setSaleDate($saleDate);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id !== null && $id >= 0 ? $id : null;
    }

    public function getProductId(): ?int
    {
        return $this->productId;
    }

    public function setProductId(?int $productId): void
    {
        $this->productId = $productId !== null && $productId >= 0 ? $productId : null;
    }

    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    public function setQuantity(?int $quantity): void
    {
        $this->quantity = $quantity !== null && $quantity >= 0 ? $quantity : null;
    }

    public function getTotalPrice(): ?float
    {
        return $this->totalPrice;
    }

    public function setTotalPrice(?float $totalPrice): void
    {
        $this->totalPrice = $totalPrice !== null && is_finite($totalPrice) && $totalPrice >= 0
            ? $totalPrice
            : null;
    }

    public function getSaleDate(): ?string
    {
        return $this->saleDate;
    }

    public function setSaleDate(?string $saleDate): void
    {
        $this->saleDate = $saleDate !== null && trim($saleDate) !== ''
            ? trim($saleDate)
            : null;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'productId' => $this->productId,
            'quantity' => $this->quantity,
            'totalPrice' => $this->totalPrice,
            'saleDate' => $this->saleDate,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}   


