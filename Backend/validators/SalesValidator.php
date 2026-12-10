<?php

/**
 * Contains validation logic for sales-related operations.
 */
class SalesValidator
{
    /**
     * @param array<string, mixed> $sale
     * @return string[]
     */
    public static function validateSale(array $sale)
    {
        $errors = [];

        if (empty($sale['product_id'])) {
            $errors[] = 'Product ID is required.';
        }

        if (empty($sale['quantity'])) {
            $errors[] = 'Quantity is required.';
        } elseif (!is_numeric($sale['quantity']) || $sale['quantity'] <= 0) {
            $errors[] = 'Quantity must be a positive number.';
        }

        if (empty($sale['price'])) {
            $errors[] = 'Price is required.';
        } elseif (!is_numeric($sale['price']) || $sale['price'] <= 0) {
            $errors[] = 'Price must be a positive number.';
        }

        return $errors;
    }
}


