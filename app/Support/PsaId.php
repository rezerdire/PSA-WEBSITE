<?php

namespace App\Support;

class PsaId
{
    public static function normalize(string $value): string
    {
        $value = mb_strtolower(trim($value));

        return $value !== '' && preg_match('/^[0-9]+$/D', $value) === 1
            ? str_pad($value, 4, '0', STR_PAD_LEFT)
            : $value;
    }
}
