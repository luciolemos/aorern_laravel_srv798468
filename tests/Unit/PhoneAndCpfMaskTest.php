<?php

namespace Tests\Unit;

use App\Support\Cpf;
use App\Support\Phone;
use PHPUnit\Framework\TestCase;

class PhoneAndCpfMaskTest extends TestCase
{
    public function test_telefone_formatado_e_link_do_whatsapp(): void
    {
        $this->assertSame('(84) 99999-8888', Phone::format('84999998888'));
        $this->assertSame('(84) 3333-4444', Phone::format('8433334444'));
        $this->assertSame('(84) 99999-8888', Phone::format('(84) 99999-8888'));
        $this->assertSame('https://wa.me/5584999998888', Phone::whatsappUrl('(84) 99999-8888'));
        $this->assertNull(Phone::whatsappUrl('123'));
    }

    public function test_cpf_mascarado_mostra_so_os_digitos_do_meio(): void
    {
        $this->assertSame('***.982.247-**', Cpf::mask('52998224725'));
        $this->assertSame('—', Cpf::mask(null));
    }
}
