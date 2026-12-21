<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PanelTest extends TestCase
{
    use RefreshDatabase;

    private function staff(UserRole $role): User
    {
        // Com 2FA já configurado, para o painel não exigir a configuração.
        return User::factory()->create(['role' => $role, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']);
    }

    public function test_every_panel_page_opens_for_admin(): void
    {
        $this->actingAs($this->staff(UserRole::Admin));

        foreach (['', '/filiacoes', '/associados', '/associados/novo', '/mandatos', '/mandatos/novo', '/cargos', '/noticias', '/noticias/nova', '/categorias', '/galeria', '/galeria/novo', '/documentos', '/pastas-de-documentos', '/links-uteis', '/grupos-de-links', '/patrocinadores', '/mensagens', '/usuarios', '/profile'] as $path) {
            $this->get('/painel'.$path)->assertOk();
        }
    }

    public function test_operador_cannot_manage_users_or_members(): void
    {
        $this->actingAs($this->staff(UserRole::Operador));
        $member = Member::create(['registration' => 'X1', 'name' => 'Ana', 'cpf' => '52998224725']);

        $this->get('/painel/noticias/nova')->assertOk();
        $this->get('/painel/associados')->assertOk();
        $this->get('/painel/usuarios')->assertForbidden();
        $this->get('/painel/associados/novo')->assertForbidden();
        $this->get('/painel/associados/'.$member->id)->assertForbidden();
    }

    public function test_associado_cannot_enter_panel(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Associado]));

        $this->get('/painel')->assertForbidden();
    }

    public function test_application_documents_are_private_to_staff(): void
    {
        Storage::fake('private');
        Storage::disk('private')->put('filiacao/x/cam.pdf', '%PDF-1.4');
        $application = MembershipApplication::forceCreate([
            'name' => 'Ana', 'email' => 'a@b.c', 'password' => 'x', 'cpf' => '52998224725', 'rg' => '1', 'cam' => '2',
            'birth_date' => '1990-01-01', 'phone' => '84999999999', 'city' => 'Natal', 'state' => 'RN', 'npor_year' => '2010',
            'military_number' => '1', 'war_name' => 'Ana', 'rank' => 'Asp Of', 'branch' => 'Infantaria', 'photo' => 'uploads/x.jpg',
            'documents' => ['filiacao/x/cam.pdf'], 'terms_accepted_at' => now(),
        ]);
        $url = route('panel.application-document', ['application' => $application, 'index' => 0]);

        $this->get($url)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['role' => UserRole::Associado]))->get($url)->assertForbidden();
        $this->actingAs($this->staff(UserRole::Operador))->get($url)->assertOk();
        $this->get(route('panel.application-document', ['application' => $application, 'index' => 5]))->assertNotFound();
    }
}
