<!-- 
 * Sanitization helper functions.
 *
 * Provides utility functions for sanitizing input data.
 -->

<?php

/**
 * Sanitization helper functions for incoming request data.
 */

function sanitizeString(array $data, string $field): string
{
    if (!isset($data[$field]) || !is_scalar($data[$field])) {
        return '';
    }

    return trim((string) filter_var((string) $data[$field], FILTER_SANITIZE_FULL_SPECIAL_CHARS));
}

function sanitizeEmail(array $data, string $field): string
{
    if (!isset($data[$field]) || !is_scalar($data[$field])) {
        return '';
    }

    $email = trim((string) filter_var((string) $data[$field], FILTER_SANITIZE_EMAIL));

    return strtolower($email);
}

function sanitizeInteger(array $data, string $field): int
{
    if (!isset($data[$field]) || !is_scalar($data[$field])) {
        return 0;
    }

    $value = filter_var(trim((string) $data[$field]), FILTER_SANITIZE_NUMBER_INT);

    return $value === false || $value === '' ? 0 : (int) $value;
}

?>

