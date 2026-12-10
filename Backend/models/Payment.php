<?php
/**
 * Represents a payment record.
 */
class Payment implements JsonSerializable
{
    private ?int $id = null;
    private ?int $invoiceId = null;
    private ?float $amount = null;
    private ?string $paymentDate = null;

    public function __construct(
        ?int $id = null,
        ?int $invoiceId = null,
        ?float $amount = null,
        ?string $paymentDate = null
    ) {
        $this->setId($id);
        $this->setInvoiceId($invoiceId);
        $this->setAmount($amount);
        $this->setPaymentDate($paymentDate);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id !== null && $id > 0 ? $id : null;
    }

    public function getInvoiceId(): ?int
    {
        return $this->invoiceId;
    }

    public function setInvoiceId(?int $invoiceId): void
    {
        $this->invoiceId = $invoiceId !== null && $invoiceId > 0 ? $invoiceId : null;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function setAmount(?float $amount): void
    {
        $this->amount = $amount !== null && is_finite($amount) && $amount >= 0 ? $amount : null;
    }

    public function getPaymentDate(): ?string
    {
        return $this->paymentDate;
    }

    public function setPaymentDate(?string $paymentDate): void
    {
        $normalizedDate = $paymentDate !== null ? trim($paymentDate) : '';

        $this->paymentDate = $normalizedDate !== '' && self::isValidDate($normalizedDate) ? $normalizedDate : null;
    }

    private static function isValidDate(string $date): bool
    {
        $formats = ['Y-m-d', 'Y-m-d H:i:s', 'Y-m-d\TH:i:s', 'Y-m-d\TH:i:sP'];

        foreach ($formats as $format) {
            $parsedDate = DateTimeImmutable::createFromFormat('!' . $format, $date);
            $errors = DateTimeImmutable::getLastErrors();

            if (
                $parsedDate !== false
                && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
                && $parsedDate->format($format) === $date
            ) {
                return true;
            }
        }

        return false;
    }

    public function isPersisted(): bool
    {
        return $this->id !== null;
    }

    public function isValid(): bool
    {
        return $this->invoiceId !== null
            && $this->amount !== null
            && $this->paymentDate !== null;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'invoiceId' => $this->invoiceId,
            'amount' => $this->amount,
            'paymentDate' => $this->paymentDate,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

