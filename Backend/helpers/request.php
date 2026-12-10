<?php

/**
 * Reads and decodes a JSON request body.
 *
 * @return array<string, mixed>
 */
function getJsonInput(): array
{
    $input = file_get_contents('php://input');

    if ($input === false || trim($input) === '') {
        return [];
    }

    $data = json_decode($input, true);

    if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
        return [];
    }

    return $data;
}
