<?php

namespace Tests\Feature;

use App\Models\Sponsor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SponsorLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_monta_os_enderecos_das_redes_a_partir_do_perfil(): void
    {
        $sponsor = new Sponsor([
            'instagram' => '@loja.exemplo',
            'facebook' => 'lojaexemplo',
            'whatsapp' => '(84) 99999-0000',
            'tiktok' => '@lojaexemplo',
            'youtube' => 'https://www.youtube.com/@lojaexemplo',
            'linkedin' => 'https://www.linkedin.com/company/loja-exemplo',
            'phone' => '84 3200-0000',
            'email' => 'contato@exemplo.com',
        ]);

        $this->assertSame([
            'instagram' => 'https://www.instagram.com/loja.exemplo',
            'facebook' => 'https://www.facebook.com/lojaexemplo',
            'whatsapp' => 'https://wa.me/5584999990000',
            'tiktok' => 'https://www.tiktok.com/@lojaexemplo',
            'youtube' => 'https://www.youtube.com/@lojaexemplo',
            'linkedin' => 'https://www.linkedin.com/company/loja-exemplo',
            'phone' => 'tel:+558432000000',
            'email' => 'mailto:contato@exemplo.com',
        ], array_column($sponsor->links(), 'url', 'key'));
    }

    public function test_ignora_enderecos_invalidos_e_campos_vazios(): void
    {
        $sponsor = new Sponsor([
            'website' => 'javascript:alert(1)',
            'linkedin' => 'linkedin.com/in/alguem',
            'facebook' => 'nome com espaço',
            'email' => 'nao-e-email',
            'instagram' => '',
        ]);

        $this->assertSame([], $sponsor->links());
    }

    public function test_home_mostra_os_botoes_e_a_ficha_do_patrocinador(): void
    {
        Storage::fake('site');

        $sponsor = Sponsor::create([
            'name' => 'Padaria Exemplo',
            'description' => 'Pães e bolos desde 1990.',
            'logo' => 'sponsors/logo.webp',
            'banner' => 'sponsors/banner.webp',
            'instagram' => 'padariaexemplo',
            'whatsapp' => '84999990000',
        ]);

        $this->get('/')->assertOk()
            ->assertSee('data-sponsor-open="patrocinador-'.$sponsor->id.'"', false)
            ->assertSee('<dialog id="patrocinador-'.$sponsor->id.'"', false)
            ->assertSee('href="https://www.instagram.com/padariaexemplo"', false)
            ->assertSee('href="https://wa.me/5584999990000"', false)
            // Os contatos ficam só na ficha, não sob a logo.
            ->assertDontSee('aria-label="Contatos de Padaria Exemplo"', false)
            ->assertSee('sponsors/banner.webp')
            ->assertSee('Pães e bolos desde 1990.');
    }
}
