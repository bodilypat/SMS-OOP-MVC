<!-- 
  database.php
  This file contains the validation logic for database-related operations.
  -->
<?php

/**
 * Contains validation logic for database-related operations.
 */
class DatabaseValidator
{
    /**
     * @param array<string, mixed> $database
     * @return string[]
     */
    public static function validateDatabase(array $database)
    {
        $errors = [];

        if (empty($database['host'])) {
            $errors[] = 'Database host is required.';
        }

        if (empty($database['username'])) {
            $errors[] = 'Database username is required.';
        }

        if (empty($database['password'])) {
            $errors[] = 'Database password is required.';
        }

        if (empty($database['dbname'])) {
            $errors[] = 'Database name is required.';
        }

        return $errors;
    }
}
