<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AnalyticsConsentTest extends TestCase
{
    use RefreshDatabase;

    private const ID = 'G-TESTE12345';

    public function test_sem_id_nao_ha_google_nem_banner(): void
    {
        $this->get('/')->assertOk()
            ->assertDontSee('data-ga4-id', false)
            ->assertDontSee('data-consent', false);

        $this->get(route('privacy'))->assertOk()
            ->assertSee('O portal usa apenas cookies essenciais')
            ->assertDontSee('Google Analytics');
    }

    public function test_com_id_mostra_o_banner_sem_carregar_o_google_antes_do_aceite(): void
    {
        config(['site.analytics.ga4' => self::ID]);

        $this->get('/')->assertOk()
            ->assertSee('data-ga4-id="'.self::ID.'"', false)
            ->assertSee('data-consent hidden', false)
            ->assertSee('data-consent-choice="granted"', false)
            ->assertSee('data-consent-open', false)
            ->assertDontSee('googletagmanager.com', false);

        $this->get(route('privacy'))->assertOk()
            ->assertSee('id="cookies"', false)
            ->assertSee('Google Analytics')
            ->assertSee('14 meses')
            ->assertSee('reveja suas preferências aqui');
    }

    public function test_entrada_area_do_associado_e_validacao_da_carteirinha_nao_sao_medidas(): void
    {
        config(['site.analytics.ga4' => self::ID]);

        $this->get(route('login'))->assertOk()->assertDontSee('data-ga4-id', false)->assertDontSee('data-consent', false);

        $user = User::forceCreate(['name' => 'Associado', 'email' => 'a@example.com', 'password' => bcrypt('x'), 'role' => UserRole::Associado]);
        $this->actingAs($user)->get(route('member.area'))->assertDontSee('data-ga4-id', false);
    }

    public function test_contato_aceito_marca_o_generate_lead_e_o_bloqueado_nao(): void
    {
        config(['site.analytics.ga4' => self::ID]);
        Mail::fake();
        $data = ['name' => 'Maria Exemplo', 'email' => 'maria@example.com', 'subject' => 'Filiação', 'message' => 'Gostaria de saber como me filiar.', 'consent' => '1'];

        $this->post(route('contact.store'), $data + ['website' => 'http://spam.example'])->assertSessionMissing('analytics_lead');

        $this->followingRedirects()->post(route('contact.store'), $data)
            ->assertSee('data-analytics-lead="contato"', false);

        $this->get(route('contact'))->assertDontSee('data-analytics-lead', false);
    }
}
