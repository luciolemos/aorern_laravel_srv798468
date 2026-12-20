<?php

namespace Tests\Unit;

use App\Support\Phone;
use PHPUnit\Framework\TestCase;

class PhoneTest extends TestCase
{
    public function test_national_tira_o_55_e_o_zero_de_longa_distancia(): void
    {
        $this->assertSame('84900001234', Phone::national('+55 84 90000-1234'));
        $this->assertSame('84900001234', Phone::national('5584900001234'));
        $this->assertSame('84900001234', Phone::national('084 90000-1234'));
        $this->assertSame('8432001234', Phone::national('+55 (84) 3200-1234'));
        $this->assertSame('84900001234', Phone::national('(84) 90000-1234'));
        // DDD 55 (Santa Maria/RS) com número completo continua como está.
        $this->assertSame('55999990000', Phone::national('(55) 99999-0000'));
    }
}
