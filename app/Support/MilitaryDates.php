<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Próximas datas militares a partir de config/military_dates.php.
 * Cada item volta com a data da próxima ocorrência (hoje incluso) e os dias que faltam.
 */
class MilitaryDates
{
    /** @return Collection<int, array{name: string, text: string, date: CarbonImmutable, days: int}> */
    public static function upcoming(int $limit = 4, ?CarbonInterface $today = null): Collection
    {
        $today = CarbonImmutable::parse($today ?? now())->setTimezone(config('app.timezone'))->startOfDay();

        return collect(config('military_dates', []))
            ->map(function (array $item) use ($today) {
                $date = $today->setDate($today->year, $item['month'], $item['day']);
                if ($date->lt($today)) {
                    $date = $date->addYear();
                }

                return [
                    'name' => $item['name'],
                    'text' => $item['text'] ?? '',
                    'date' => $date,
                    'days' => (int) $today->diffInDays($date),
                ];
            })
            ->sortBy('date')
            ->take($limit)
            ->values();
    }
}
