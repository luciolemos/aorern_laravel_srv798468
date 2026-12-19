<?php

namespace App\Support;

/**
 * CPF: só os dígitos e a conferência dos dígitos verificadores.
 */
final class Cpf
{
    public static function digits(?string $value): string
    {
        return preg_replace('/\D/', '', (string) $value);
    }

    public static function isValid(?string $value): bool
    {
        $cpf = self::digits($value);
        if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        for ($length = 9; $length < 11; $length++) {
            $sum = 0;
            for ($i = 0; $i < $length; $i++) {
                $sum += (int) $cpf[$i] * ($length + 1 - $i);
            }
            if ((int) $cpf[$length] !== ((10 * $sum) % 11) % 10) {
                return false;
            }
        }

        return true;
    }

    /** Para listas: "52998224725" → "***.982.247-**" (só os dígitos do meio, como no gov.br). */
    public static function mask(?string $value): string
    {
        $cpf = self::digits($value);

        return strlen($cpf) === 11 ? '***.'.substr($cpf, 3, 3).'.'.substr($cpf, 6, 3).'-**' : '—';
    }

    public static function format(?string $value): string
    {
        $cpf = self::digits($value);

        return strlen($cpf) === 11 ? substr($cpf, 0, 3).'.'.substr($cpf, 3, 3).'.'.substr($cpf, 6, 3).'-'.substr($cpf, 9) : (string) $value;
    }
}
