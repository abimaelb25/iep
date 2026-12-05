<?php

namespace App\Domain\Tenancy;

use InvalidArgumentException;

final class Uuid
{
    public static function validate(string $value): string
    {
        if (!preg_match('/\A[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}\z/i', $value)) {
            throw new InvalidArgumentException('Identificador inválido.');
        }
        return strtolower($value);
    }
}
