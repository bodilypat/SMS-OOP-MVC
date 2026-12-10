<?php

/**
 * Validation helpers for customer data.
 */
class CustomerValidator
{
  /**
   * Validate customer fields and return an array of field-specific errors.
   * The name and email fields are required; phone and address are optional.
   *
   * @param array $customer
   * @return array<string, string>
   */
  public static function validate(array $customer): array
  {
    $errors = [];

    $name = isset($customer['name']) && is_string($customer['name'])
      ? trim($customer['name'])
      : '';
    if ($name === '') {
      $errors['name'] = 'Name is required.';
    } elseif (strlen($name) > 100) {
      $errors['name'] = 'Name must be 100 characters or fewer.';
    }

    $email = isset($customer['email']) && is_string($customer['email'])
      ? trim($customer['email'])
      : '';
    if ($email === '') {
      $errors['email'] = 'Email is required.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
      $errors['email'] = 'Enter a valid email address.';
    }

    if (isset($customer['phone'])) {
      if (!is_string($customer['phone'])) {
        $errors['phone'] = 'Phone number must be text.';
      } elseif (trim($customer['phone']) !== '') {
        $phone = trim($customer['phone']);
        $digits = preg_replace('/\D/', '', $phone);
        if (!preg_match('/^[+\d().\s-]+$/', $phone) || strlen($digits) < 7 || strlen($digits) > 15) {
          $errors['phone'] = 'Enter a valid phone number.';
        }
      }
    }

    if (isset($customer['address']) && (!is_string($customer['address']) || strlen(trim($customer['address'])) > 255)) {
      $errors['address'] = 'Address must be text with 255 characters or fewer.';
    }

    return $errors;
  }
}

?>
        