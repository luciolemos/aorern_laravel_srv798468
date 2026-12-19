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

        $this->assertSame(['Dia do Magistério Militar', 'Tomada de Monte Castello', 'Dia da Engenharia'], $dates->pluck('name')->all());
        $this->assertSame('2027-02-08', $dates[0]['date']->toDateString());
        $this->assertSame(53, $dates[0]['days']);
    }

    public function test_aniversario_da_aore_conta_os_anos_da_ocorrencia(): void
    {
        $dates = MilitaryDates::upcoming(1, CarbonImmutable::parse('2026-12-01', 'America/Fortaleza'));
        $this->assertSame('Aniversário da AORE/RN', $dates[0]['name']);
        $this->assertSame('Fundada em 10 de dezembro de 1993: 33 anos.', $dates[0]['text']);

        $next = MilitaryDates::upcoming(1, CarbonImmutable::parse('2027-12-10', 'America/Fortaleza'));
        $this->assertSame('Fundada em 10 de dezembro de 1993: 34 anos.', $next[0]['text']);
        $this->assertSame(0, $next[0]['days']);
    }

    public function test_patrona_da_familia_militar_em_18_de_setembro(): void
    {
        $dates = MilitaryDates::upcoming(1, CarbonImmutable::parse('2026-09-08', 'America/Fortaleza'));
        $this->assertSame('Patrona da Família Militar', $dates[0]['name']);
        $this->assertSame('2026-09-18', $dates[0]['date']->toDateString());
    }

    public function test_dia_do_oficial_da_reserva_em_4_de_novembro(): void
    {
        $dates = MilitaryDates::upcoming(1, CarbonImmutable::parse('2026-11-01', 'America/Fortaleza'));
        $this->assertSame('Dia do Oficial da Reserva', $dates[0]['name']);
        $this->assertSame(3, $dates[0]['days']);
    }

    public function test_today_counts_as_upcoming_with_zero_days(): void
    {
        $dates = MilitaryDates::upcoming(1, CarbonImmutable::parse('2026-08-25 23:30', 'America/Fortaleza'));

        $this->assertSame('Dia do Soldado', $dates[0]['name']);
        $this->assertSame(0, $dates[0]['days']);
    }
}
