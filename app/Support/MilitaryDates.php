<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Próximas datas militares a partir de config/military_dates.php.
 * Cada item volta com a data da próxima ocorrência (hoje incluso) e os dias que faltam;
 * com 'since', o ":anos" do texto vira a idade da data naquela ocorrência.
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

                $text = $item['text'] ?? '';
                if (isset($item['since'])) {
                    $text = str_replace(':anos', (string) ($date->year - $item['since']), $text);
                }

                return [
                    'name' => $item['name'],
                    'text' => $text,
                    'date' => $date,
                    'days' => (int) $today->diffInDays($date),
                ];
            })
            ->sortBy('date')
            ->take($limit)
            ->values();
    }
}
