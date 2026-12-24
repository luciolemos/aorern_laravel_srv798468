<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\Sponsors\Pages\ManageSponsors;
use App\Models\Sponsor;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SponsorLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_monta_os_enderecos_das_redes_a_partir_do_perfil(): void
    {
        $sponsor = new Sponsor([
            'name' => 'Loja Exemplo',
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
            'whatsapp' => 'https://wa.me/5584999990000?text=Ol%C3%A1%21%20Encontrei%20Loja%20Exemplo%20no%20site%20da%20AORE%2FRN%20e%20gostaria%20de%20mais%20informa%C3%A7%C3%B5es.',
            'tiktok' => 'https://www.tiktok.com/@lojaexemplo',
            'youtube' => 'https://www.youtube.com/@lojaexemplo',
            'linkedin' => 'https://www.linkedin.com/company/loja-exemplo',
            'phone' => 'tel:+558432000000',
            'email' => 'mailto:contato@exemplo.com?subject=Contato%20pelo%20site%20da%20AORE%2FRN',
        ], array_column($sponsor->links(), 'url', 'key'));

        // Telefone e e-mail aparecem escritos e são copiados ao clicar.
        $this->assertSame(['phone' => '(84) 3200-0000', 'email' => 'contato@exemplo.com'], array_column($sponsor->links(), 'copy', 'key'));
        $this->assertSame('(84) 3200-0000', array_column($sponsor->links(), 'label', 'key')['phone']);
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

    public function test_secao_de_patrocinadores_fica_oculta_sem_a_configuracao(): void
    {
        Storage::fake('site');
        config(['site.show_sponsors' => false]);
        Sponsor::create(['name' => 'Padaria Exemplo', 'logo' => 'sponsors/logo.webp']);

        $this->get('/')->assertOk()
            ->assertDontSee('Patrocinadores e parceiros')
            ->assertDontSee('Padaria Exemplo');
    }

    public function test_home_mostra_os_botoes_e_a_ficha_do_patrocinador(): void
    {
        Storage::fake('site');
        config(['site.show_sponsors' => true]);

        $sponsor = Sponsor::create([
            'name' => 'Padaria Exemplo',
            'description' => 'Pães e bolos desde 1990.',
            'logo' => 'sponsors/logo.webp',
            'banner' => 'sponsors/banner.webp',
            'instagram' => 'padariaexemplo',
            'whatsapp' => '84999990000',
            'whatsapp_message' => 'Quero o cardápio da {nome}',
            'email' => 'contato@padaria.com',
        ]);

        $this->get('/')->assertOk()
            ->assertSee('data-sponsor-open="patrocinador-'.$sponsor->id.'"', false)
            ->assertSee('<dialog id="patrocinador-'.$sponsor->id.'"', false)
            ->assertSee('href="https://www.instagram.com/padariaexemplo"', false)
            ->assertSee('href="https://wa.me/5584999990000?text=Quero%20o%20card%C3%A1pio%20da%20Padaria%20Exemplo"', false)
            // Os contatos ficam só na ficha, não sob a logo.
            ->assertDontSee('aria-label="Contatos de Padaria Exemplo"', false)
            ->assertSee('data-copy="contato@padaria.com"', false)
            ->assertSee('data-copied="E-mail copiado"', false)
            ->assertSee('href="mailto:contato@padaria.com?subject=Contato%20pelo%20site%20da%20AORE%2FRN"', false)
            ->assertSee('sponsors/banner.webp')
            ->assertSee('Pães e bolos desde 1990.');
    }

    public function test_painel_guarda_a_mensagem_do_whatsapp(): void
    {
        Storage::fake('site')->put('sponsors/logo.webp', 'logo');
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        $sponsor = Sponsor::create(['name' => 'Padaria Exemplo', 'logo' => 'sponsors/logo.webp', 'whatsapp' => '84999990000']);

        Livewire::test(ManageSponsors::class)
            ->mountAction(TestAction::make('edit')->table($sponsor))
            ->setActionData(['whatsapp_message' => 'Olá, quero fazer uma encomenda.'])
            ->callMountedAction()
            ->assertHasNoActionErrors();

        $this->assertSame('Olá, quero fazer uma encomenda.', $sponsor->fresh()->whatsapp_message);
        $this->assertStringEndsWith('?text=Ol%C3%A1%2C%20quero%20fazer%20uma%20encomenda.', $sponsor->fresh()->whatsappUrl());
    }
}
