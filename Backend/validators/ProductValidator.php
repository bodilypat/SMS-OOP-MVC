<?php

/**
 * Product validator functions for validating product-related data.
 */

class ProductValidator
{
  /**
   * Validate product fields and return an array of field-specific errors.
   * The name and price fields are required; description is optional.
   *
   * @param array $product
   * @return array<string, string>
   */
  public static function validate(array $product): array
  {
    $errors = [];

    $name = isset($product['name']) && is_string($product['name'])
      ? trim($product['name'])
      : '';
    if ($name === '') {
      $errors['name'] = 'Name is required.';
    } elseif (strlen($name) > 100) {
      $errors['name'] = 'Name must be 100 characters or fewer.';
    }

    $price = isset($product['price']) ? $product['price'] : null;
    if ($price === null || !is_numeric($price) || $price < 0) {
      $errors['price'] = 'Price must be a non-negative number.';
    }

    if (isset($product['description']) && (!is_string($product['description']) || strlen(trim($product['description'])) > 255)) {
      $errors['description'] = 'Description must be text with 255 characters or fewer.';
    }

    return $errors;
  }
}

?>