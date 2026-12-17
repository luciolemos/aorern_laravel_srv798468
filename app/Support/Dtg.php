<?php

namespace App\Support;

use Carbon\CarbonInterface;

/**
 * Data-hora-grupo (DTG), o formato de data das mensagens militares:
 * DDHHMM + letra do fuso + mês abreviado + ano com dois dígitos.
 * Ex.: 17 de dezembro de 2026, 14h30 em Natal (UTC−3, fuso "P") → "171430P DEZ 26".
 */
class Dtg
{
    private const MONTHS = ['JAN', 'FEV', 'MAR', 'ABR', 'MAI', 'JUN', 'JUL', 'AGO', 'SET', 'OUT', 'NOV', 'DEZ'];

    /** Letras dos fusos horários militares, pelo deslocamento em horas em relação ao UTC. */
    private const ZONES = [
        0 => 'Z',
        1 => 'A', 2 => 'B', 3 => 'C', 4 => 'D', 5 => 'E', 6 => 'F', 7 => 'G', 8 => 'H', 9 => 'I', 10 => 'K', 11 => 'L', 12 => 'M',
        -1 => 'N', -2 => 'O', -3 => 'P', -4 => 'Q', -5 => 'R', -6 => 'S', -7 => 'T', -8 => 'U', -9 => 'V', -10 => 'W', -11 => 'X', -12 => 'Y',
    ];

    public static function format(?CarbonInterface $at): ?string
    {
        if (! $at) {
            return null;
        }

        $local = $at->copy()->setTimezone(config('app.timezone'));
        $offset = intdiv($local->getOffset(), 3600);
        $zone = $local->getOffset() % 3600 === 0 ? (self::ZONES[$offset] ?? 'J') : 'J'; // J = hora local sem letra própria

        return $local->format('dHi').$zone.' '.self::MONTHS[$local->month - 1].' '.$local->format('y');
    }
}
