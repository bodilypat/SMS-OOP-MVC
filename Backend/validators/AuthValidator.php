<?php

/**
 * Auth validator functions for validating authentication-related data.
 */
class AuthValidator
{
    public static function validateEmail(mixed $email): bool
    {
        if (!is_string($email) || trim($email) === '') {
            return false;
        }

        return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function validatePassword(mixed $password): bool
    {
        return is_string($password) && strlen($password) >= 8;
    }

    public static function validateLogin(mixed $email, mixed $password): bool
    {
        return self::validateEmail($email)
            && is_string($password)
            && trim($password) !== '';
    }
}
?>
