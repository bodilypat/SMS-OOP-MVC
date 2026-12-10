<?php
/**
 * Represents a sale item record.
 */
class SaleItem implements JsonSerializable
{
    private ?int $id = null;
    private ?int $saleId = null;
    private ?int $productId = null;
    private ?int $quantity = null;
    private ?float $totalPrice = null;

    public function __construct(?int $id = null, ?int $saleId = null, ?int $productId = null, ?int $quantity = null, ?float $totalPrice = null)
    {
        $this->setId($id);
        $this->setSaleId($saleId);
        $this->setProductId($productId);
        $this->setQuantity($quantity);
        $this->setTotalPrice($totalPrice);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id !== null && $id > 0 ? $id : null;
    }

    public function getSaleId(): ?int
    {
        return $this->saleId;
    }

    public function setSaleId(?int $saleId): void
    {
        $this->saleId = $saleId !== null && $saleId > 0 ? $saleId : null;
    }

    public function getProductId(): ?int
    {
        return $this->productId;
    }

    public function setProductId(?int $productId): void
    {
        $this->productId = $productId !== null && $productId > 0 ? $productId : null;
    }

    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    public function setQuantity(?int $quantity): void
    {
        $this->quantity = $quantity !== null && $quantity > 0 ? $quantity : null;
    }

    public function getTotalPrice(): ?float
    {
        return $this->totalPrice;
    }

    public function setTotalPrice(?float $totalPrice): void
    {
        $this->totalPrice = $totalPrice !== null
            && is_finite($totalPrice)
            && $totalPrice >= 0
            ? $totalPrice
            : null;
    }

    public function isValid(): bool
    {
        return $this->saleId !== null
            && $this->productId !== null
            && $this->quantity !== null
            && $this->totalPrice !== null;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'saleId' => $this->saleId,
            'productId' => $this->productId,
            'quantity' => $this->quantity,
            'totalPrice' => $this->totalPrice,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
