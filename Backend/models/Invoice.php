<?php
/**
 * Represents an invoice record.
 */
class Invoice implements JsonSerializable
{
    private ?int $id = null;
    private ?int $customerId = null;
    private ?float $totalAmount = null;
    private ?float $paidAmount = 0.0;
    private ?string $invoiceDate = null;

    public function __construct(
        ?int $id = null,
        ?int $customerId = null,
        ?float $totalAmount = null,
        ?string $invoiceDate = null,
        ?float $paidAmount = 0.0
    ) {
        $this->setId($id);
        $this->setCustomerId($customerId);
        $this->setTotalAmount($totalAmount);
        $this->setPaidAmount($paidAmount);
        $this->setInvoiceDate($invoiceDate);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id !== null && $id > 0 ? $id : null;
    }

    public function getCustomerId(): ?int
    {
        return $this->customerId;
    }

    public function setCustomerId(?int $customerId): void
    {
        $this->customerId = $customerId !== null && $customerId > 0
            ? $customerId
            : null;
    }

    public function getTotalAmount(): ?float
    {
        return $this->totalAmount;
    }

    public function setTotalAmount(?float $totalAmount): void
    {
        $this->totalAmount = $totalAmount !== null
            && is_finite($totalAmount)
            && $totalAmount >= 0
            ? $totalAmount
            : null;
    }

    public function getPaidAmount(): ?float
    {
        return $this->paidAmount;
    }

    public function setPaidAmount(?float $paidAmount): void
    {
        $this->paidAmount = $paidAmount !== null
            && is_finite($paidAmount)
            && $paidAmount >= 0
            ? $paidAmount
            : null;
    }

    public function getBalanceDue(): ?float
    {
        if ($this->totalAmount === null || $this->paidAmount === null) {
            return null;
        }

        return max(0.0, $this->totalAmount - $this->paidAmount);
    }

    public function getInvoiceDate(): ?string
    {
        return $this->invoiceDate;
    }

    public function setInvoiceDate(?string $invoiceDate): void
    {
        $normalizedDate = $invoiceDate !== null ? trim($invoiceDate) : '';

        $this->invoiceDate = $normalizedDate !== ''
            && self::isValidDate($normalizedDate)
            ? $normalizedDate
            : null;
    }

    private static function isValidDate(string $date): bool
    {
        $formats = ['Y-m-d', 'Y-m-d H:i:s', 'Y-m-d\TH:i:s'];

        foreach ($formats as $format) {
            $parsedDate = DateTimeImmutable::createFromFormat('!' . $format, $date);
            $errors = DateTimeImmutable::getLastErrors();

            if (
                $parsedDate !== false
                && ($errors === false
                    || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
                && $parsedDate->format($format) === $date
            ) {
                return true;
            }
        }

        return false;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'customerId' => $this->customerId,
            'totalAmount' => $this->totalAmount,
            'paidAmount' => $this->paidAmount,
            'balanceDue' => $this->getBalanceDue(),
            'invoiceDate' => $this->invoiceDate,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

