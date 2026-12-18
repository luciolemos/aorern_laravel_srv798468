<?php

namespace Tests\Unit;

use App\Support\MilitaryDates;
use Carbon\CarbonImmutable;
use Tests\TestCase;

class MilitaryDatesTest extends TestCase
{
    public function test_lists_upcoming_dates_wrapping_to_next_year(): void
    {
        $dates = MilitaryDates::upcoming(3, CarbonImmutable::parse('2026-12-17 10:00', 'America/Fortaleza'));

        $this->assertSame(['Dia da Engenharia', 'Dia da Intendência', 'Dia do Exército'], $dates->pluck('name')->all());
        $this->assertSame('2027-04-10', $dates[0]['date']->toDateString());
        $this->assertSame(114, $dates[0]['days']);
    }

    public function test_today_counts_as_upcoming_with_zero_days(): void
    {
        $dates = MilitaryDates::upcoming(1, CarbonImmutable::parse('2026-08-25 23:30', 'America/Fortaleza'));

        $this->assertSame('Dia do Soldado', $dates[0]['name']);
        $this->assertSame(0, $dates[0]['days']);
    }
}
