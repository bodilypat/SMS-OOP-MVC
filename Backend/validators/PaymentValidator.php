<?php

/**
 * Contains validation logic for payment-related operations.
 */
class PaymentValidator
{
    /**
     * @param array<string, mixed> $payment
     * @return string[]
     */
    public static function validatePayment(array $payment)
    {
        $errors = [];

        if (empty($payment['amount'])) {
            $errors[] = 'Amount is required.';
        } elseif (!is_numeric($payment['amount']) || $payment['amount'] <= 0) {
            $errors[] = 'Amount must be a positive number.';
        }

        if (empty($payment['method'])) {
            $errors[] = 'Payment method is required.';
        }

        return $errors;
    }
}

