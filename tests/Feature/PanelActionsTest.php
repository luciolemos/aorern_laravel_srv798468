<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Enums\DigitalCardStatus;
use App\Enums\PostStatus;
use App\Enums\UserRole;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Filament\Resources\Members\RelationManagers\DigitalCardsRelationManager;
use App\Filament\Resources\MembershipApplications\Pages\ViewMembershipApplication;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Models\BoardTerm;
use App\Models\GalleryAlbum;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Post;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class PanelActionsTest extends TestCase
{
    use RefreshDatabase;

    private function staff(UserRole $role): User
    {
        return User::factory()->create(['role' => $role, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']);
    }

    private function application(): MembershipApplication
    {
        return MembershipApplication::forceCreate([
            'name' => 'Carlos Pereira', 'email' => 'carlos@x.com', 'password' => Hash::make('Senha12345'), 'cpf' => '52998224725',
            'rg' => '1', 'birth_date' => '1990-01-01', 'phone' => '84999999999', 'city' => 'Natal', 'state' => 'RN',
            'npor_year' => '2012', 'military_number' => '15', 'war_name' => 'Pereira', 'rank' => 'Asp Of', 'branch' => 'Infantaria',
            'photo' => 'uploads/filiacao/x.webp', 'documents' => [], 'terms_accepted_at' => now(), 'status' => ApplicationStatus::Pendente,
        ]);
    }

    public function test_record_pages_open(): void
    {
        $this->actingAs($this->staff(UserRole::Admin));
        $member = Member::create(['registration' => 'X1', 'name' => 'Ana', 'cpf' => '11144477735']);
        $term = BoardTerm::create(['name' => 'Diretoria', 'starts_on' => '2026-01-01']);
        $post = Post::create(['title' => 'Olá', 'slug' => 'ola', 'body' => '<p>Texto</p>']);
        $album = GalleryAlbum::create(['name' => 'Álbum', 'slug' => 'album']);

        $this->get('/painel/filiacoes/'.$this->application()->id)->assertOk()->assertSee('CARLOS PEREIRA');
        $this->get('/painel/associados/'.$member->id)->assertOk();
        $this->get('/painel/mandatos/'.$term->id)->assertOk();
        $this->get('/painel/noticias/'.$post->id)->assertOk();
        $this->get('/painel/galeria/'.$album->id)->assertOk();
    }

    public function test_ficha_do_associado_mostra_os_documentos_da_filiacao(): void
    {
        $this->actingAs($this->staff(UserRole::Admin));
        $application = $this->application();
        $application->forceFill(['documents' => ['filiacao/x/comprovante-npor-certificado-abc123.pdf', 'filiacao/x/identidade-rg-def456.jpg']])->save();
        $member = Member::create(['registration' => '2012-15', 'name' => 'CARLOS PEREIRA', 'cpf' => '52998224725']);
        $application->forceFill(['member_id' => $member->id])->save();
        $avulso = Member::create(['registration' => 'X2', 'name' => 'BENEMÉRITO', 'cpf' => '11144477735']);

        $this->get('/painel/associados/'.$member->id)->assertOk()
            ->assertSee('Documentos da filiação')
            ->assertSee('Comprovante do NPOR')->assertSee('comprovante-npor-certificado-abc123.pdf')
            ->assertSee('Identidade')
            ->assertSee(route('panel.application-document', ['application' => $application, 'index' => 1]), false)
            ->assertSee('Ver pedido de filiação')
            ->assertSee('/painel/filiacoes/'.$application->id, false);

        $this->get('/painel/associados/'.$avulso->id)->assertOk()
            ->assertSee('Cadastrado pelo painel, sem pedido de filiação pelo site.')
            ->assertDontSee('Ver pedido de filiação');
    }

    public function test_lista_de_associados_mostra_contato_e_nao_expoe_cpf(): void
    {
        $this->actingAs($this->staff(UserRole::Admin));
        Member::create(['registration' => '2010-10', 'name' => 'Ana', 'cpf' => '52998224725', 'email' => 'ana@x.com', 'phone' => '84999998888', 'status' => 'ativo']);

        $this->get('/painel/associados')->assertOk()
            ->assertSee('(84) 99999-8888')->assertSee('https://wa.me/5584999998888')
            ->assertSee('mailto:ana@x.com')
            ->assertDontSee('52998224725')->assertDontSee('529.982.247-25');

        // Com a coluna CPF ligada, aparece só mascarado.
        Livewire::test(\App\Filament\Resources\Members\Pages\ListMembers::class)
            ->toggleAllTableColumns()
            ->assertSee('***.982.247-**')->assertDontSee('529.982.247-25');
    }

    public function test_manuals_page_shows_both_documents(): void
    {
        $this->actingAs($this->staff(UserRole::Operador));

        $this->get('/painel/manuais')->assertOk()->assertSee('Manual do painel da AORE/RN');
        $this->get('/painel/manuais?doc=identidade')->assertOk()->assertSee('Saira Stencil One');
    }

    public function test_secretary_email_links_to_existing_panel_page(): void
    {
        $application = $this->application();
        $html = (new \App\Mail\MembershipUpdate($application, 'new', forSecretary: true))->render();

        $this->assertStringContainsString('/painel/filiacoes/'.$application->id, $html);
        $this->assertMatchesRegularExpression('~<div class="preheader"[^>]*>[^<]*pediu filiação\.~', $html);
        $this->assertStringNotContainsString('membership-applications', $html);
    }

    public function test_approve_action_from_panel(): void
    {
        Mail::fake();
        $this->actingAs($this->staff(UserRole::Gerente));
        $application = $this->application();

        Livewire::test(ViewMembershipApplication::class, ['record' => $application->getRouteKey()])
            ->callAction('approve', data: ['category' => 'efetivo', 'note' => 'Seja bem-vindo'])
            ->assertHasNoActionErrors();

        $application->refresh();
        $this->assertSame(ApplicationStatus::Aprovada, $application->status);
        $this->assertSame('2012-15', $application->member->registration);
        $this->assertTrue(Hash::check('Senha12345', $application->user->password));
    }

    public function test_operador_sees_no_review_actions(): void
    {
        $this->actingAs($this->staff(UserRole::Operador));

        Livewire::test(ViewMembershipApplication::class, ['record' => $this->application()->getRouteKey()])
            ->assertActionHidden('approve')
            ->assertActionHidden('reject');
    }

    public function test_issue_card_from_member_page(): void
    {
        $this->actingAs($this->staff(UserRole::Admin));
        $member = Member::create(['registration' => 'X1', 'name' => 'Ana', 'cpf' => '11144477735', 'status' => 'ativo', 'category' => 'efetivo']);

        Livewire::test(DigitalCardsRelationManager::class, ['ownerRecord' => $member, 'pageClass' => EditMember::class])
            ->callAction(TestAction::make('issue')->table(), data: ['valid_until' => now()->addYear()->toDateString()])
            ->assertHasNoActionErrors();

        $this->assertSame(DigitalCardStatus::Ativa, $member->digitalCards()->sole()->status);
    }

    public function test_operador_post_goes_to_review_and_cannot_publish(): void
    {
        $operador = $this->staff(UserRole::Operador);
        $this->actingAs($operador);

        Livewire::test(CreatePost::class)
            ->fillForm(['title' => 'Encontro da turma 2010', 'slug' => 'encontro-2010', 'body' => '<p>Foi ótimo.</p>', 'status' => 'published'])
            ->call('create')
            ->assertHasFormErrors(['status']);

        Livewire::test(CreatePost::class)
            ->fillForm(['title' => 'Encontro da turma 2010', 'slug' => 'encontro-2010', 'body' => '<p>Foi ótimo.</p>', 'status' => 'in_review'])
            ->call('create')
            ->assertHasNoFormErrors();

        $post = Post::sole();
        $this->assertSame(PostStatus::InReview, $post->status);
        $this->assertSame($operador->id, $post->author_id);
        $this->get(route('news.show', $post->slug))->assertOk(); // prévia para a equipe
        auth()->logout();
        $this->get(route('news.show', $post->slug))->assertNotFound();
    }

    public function test_menu_do_usuario_abrevia_ipv6_do_acesso_anterior(): void
    {
        $user = $this->staff(UserRole::Admin);
        $user->forceFill(['previous_login_at' => now()->subDay(), 'previous_login_ip' => '2804:2140:da86:aa00:b9eb:2f0a:56ae:dc9b'])->save();
        $this->actingAs($user);

        $this->get('/painel')->assertOk()
            ->assertSee('IP 2804:2140:da86:aa00:…')
            ->assertSee('title="IP: 2804:2140:da86:aa00:b9eb:2f0a:56ae:dc9b', false)
            ->assertDontSee('IP 2804:2140:da86:aa00:b9eb');
    }
}
