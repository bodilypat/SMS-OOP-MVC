<?php

declare(strict_types=1);

/**
 * Represents the application settings for a store.
 */
class Setting implements JsonSerializable
{
    private ?int $id = null;
    private ?string $storeName = null;
    private ?string $storeAddress = null;

    public function __construct(
        ?int $id = null,
        ?string $storeName = null,
        ?string $storeAddress = null
    ) {
        $this->setId($id);
        $this->setStoreName($storeName);
        $this->setStoreAddress($storeAddress);
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'storeName' => $this->storeName,
            'storeAddress' => $this->storeAddress,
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

    public function getStoreName(): ?string
    {
        return $this->storeName;
    }

    public function setStoreName(?string $storeName): void
    {
        $this->storeName = $this->normalizeOptionalText($storeName);
    }

    public function getStoreAddress(): ?string
    {
        return $this->storeAddress;
    }

    public function setStoreAddress(?string $storeAddress): void
    {
        $this->storeAddress = $this->normalizeOptionalText($storeAddress);
    }

    private function normalizeOptionalText(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }
}
