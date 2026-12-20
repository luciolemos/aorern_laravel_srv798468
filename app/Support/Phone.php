<?php

namespace App\Support;

/**
 * Telefone brasileiro: formatação para exibir e link do WhatsApp.
 * Aceita o número gravado só com dígitos ou já formatado.
 */
final class Phone
{
    public static function digits(?string $value): string
    {
        return preg_replace('/\D/', '', (string) $value);
    }

    /**
     * Só DDD + número: tira o +55 e o 0 de longa distância que muita gente digita
     * ("+55 84 99999-8888", "084 99999-8888" → "84999998888").
     */
    public static function national(?string $value): string
    {
        $d = self::digits($value);

        if (strlen($d) >= 12 && str_starts_with($d, '55')) {
            $d = substr($d, 2);
        }
        if (in_array(strlen($d), [11, 12], true) && str_starts_with($d, '0')) {
            $d = substr($d, 1);
        }

        return $d;
    }

    /** "84999998888" → "(84) 99999-8888"; "8433334444" → "(84) 3333-4444". */
    public static function format(?string $value): string
    {
        $d = self::digits($value);

        return match (strlen($d)) {
            11 => sprintf('(%s) %s-%s', substr($d, 0, 2), substr($d, 2, 5), substr($d, 7)),
            10 => sprintf('(%s) %s-%s', substr($d, 0, 2), substr($d, 2, 4), substr($d, 6)),
            default => (string) $value,
        };
    }

    /** Link para conversar no WhatsApp (DDI 55); null se o número não tiver DDD + número. */
    public static function whatsappUrl(?string $value): ?string
    {
        $d = self::digits($value);

        return in_array(strlen($d), [10, 11], true) ? 'https://wa.me/55'.$d : null;
    }
}
