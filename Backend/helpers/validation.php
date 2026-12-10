<?php

/**
 * Validation helper functions for incoming request data.
 */

function validateRequired(array $data, string $field): bool
{
    if (!array_key_exists($field, $data) || $data[$field] === null) {
        return false;
    }

    if (is_string($data[$field])) {
        return trim($data[$field]) !== '';
    }

    return !is_array($data[$field]);
}

function validateEmail(array $data, string $field): bool
{
    if (!validateRequired($data, $field)) {
        return false;
    }

    return is_string($data[$field]) && filter_var($data[$field], FILTER_VALIDATE_EMAIL) !== false;
}

function validateLength(array $data, string $field, int $min, ?int $max = null): bool
{
    if (!validateRequired($data, $field) || !is_string($data[$field])) {
        return false;
    }

    $length = mb_strlen(trim($data[$field]), 'UTF-8');

    return $length >= $min && ($max === null || $length <= $max);
}

function validateInteger(array $data, string $field): bool
{
    if (!validateRequired($data, $field)) {
        return false;
    }

    return filter_var($data[$field], FILTER_VALIDATE_INT) !== false;
}

function validateIn(array $data, string $field, array $allowedValues): bool
{
    if (!validateRequired($data, $field)) {
        return false;
    }

    return in_array($data[$field], $allowedValues, true);
}

function validateData(array $data, array $rules): array
{
    $errors = [];

    foreach ($rules as $field => $fieldRules) {
        foreach ($fieldRules as $rule) {
            $valid = true;

            if ($rule === 'required') {
                $valid = validateRequired($data, $field);
            } elseif ($rule === 'email') {
                $valid = validateEmail($data, $field);
            } elseif (str_starts_with($rule, 'length:')) {
                $parts = explode(',', substr($rule, 7));
                $min = (int) ($parts[0] ?? 0);
                $max = isset($parts[1]) ? (int) $parts[1] : null;
                $valid = validateLength($data, $field, $min, $max);
            } elseif ($rule === 'integer') {
                $valid = validateInteger($data, $field);
            } elseif (str_starts_with($rule, 'in:')) {
                $allowedValues = explode(',', substr($rule, 3));
                $valid = validateIn($data, $field, $allowedValues);
            }

            if (!$valid) {
                $errors[$field][] = $rule;
                break;
            }
        }
    }

    return $errors;
}

