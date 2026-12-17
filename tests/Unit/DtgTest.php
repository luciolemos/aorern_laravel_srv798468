<?php

namespace Tests\Unit;

use App\Support\Dtg;
use Carbon\CarbonImmutable;
use Tests\TestCase;

class DtgTest extends TestCase
{
    public function test_formata_na_hora_de_natal_com_fuso_p(): void
    {
        config(['app.timezone' => 'America/Fortaleza']);

        // 17:30 UTC = 14:30 em Natal (UTC−3)
        $this->assertSame('171430P DEZ 26', Dtg::format(CarbonImmutable::parse('2026-12-17 17:30:00', 'UTC')));
        // virada de dia: 01:05 UTC de 1º de março = 22:05 de 28 de fevereiro em Natal
        $this->assertSame('282205P FEV 27', Dtg::format(CarbonImmutable::parse('2027-03-01 01:05:00', 'UTC')));
    }

    public function test_utc_usa_fuso_z_e_nulo_devolve_nulo(): void
    {
        config(['app.timezone' => 'UTC']);

        $this->assertSame('010900Z JAN 27', Dtg::format(CarbonImmutable::parse('2027-01-01 09:00:00', 'UTC')));
        $this->assertNull(Dtg::format(null));
    }
}
