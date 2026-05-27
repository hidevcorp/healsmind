<?php

declare(strict_types=1);

namespace App\Core;

final class Validator
{
    public static function required(array $input, array $fields): array
    {
        $errors = [];
        foreach ($fields as $field) {
            if (!array_key_exists($field, $input) || $input[$field] === '') {
                $errors[$field][] = 'The field is required.';
            }
        }
        return $errors;
    }
}
