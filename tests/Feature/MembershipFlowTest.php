<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Enums\DigitalCardStatus;
use App\Enums\MemberCategory;
use App\Enums\UserRole;
use App\Mail\MembershipUpdate;
use App\Models\DigitalCard;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\User;
use App\Services\MembershipWorkflow;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MembershipFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('site');
        Storage::fake('private');
        Mail::fake();
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'João da Silva Reservista',
            'email' => 'Joao@Exemplo.com',
            'password' => 'Senha12345',
            'password_confirmation' => 'Senha12345',
            'cpf' => '529.982.247-25',
            'rg' => '001234567',
            'birth_date' => '1990-05-10',
            'birth_state' => 'RN',
            'birth_city' => 'Mossoró',
            'phone' => '(84) 99999-1234',
            'state' => 'RN',
            'city' => 'Natal',
            'npor_year' => 2010,
            'military_number' => '7',
            'war_name' => 'Silva',
            'rank' => 'Asp Of',
            'branch' => 'Infantaria',
            'military_situation' => 'Reserva de 2ª Classe (R/2)',
            'photo' => UploadedFile::fake()->image('foto.jpg', 600, 600),
            'npor_proof' => [UploadedFile::fake()->create('Certificado Aspirante.pdf', 200, 'application/pdf')],
            'npor_16bi' => '1',
            'annual_fee' => '1',
            'terms' => '1',
        ], $overrides);
    }

    public function test_formulario_pede_o_certificado_de_aspirante_e_nao_o_cam(): void
    {
        $this->get(route('membership.create'))->assertOk()
            ->assertSee('Comprovante de conclusão do NPOR')->assertSee('Documento de identidade (opcional)')->assertSee('Plano de chamada')->assertSee('Dados da formação (NPOR do 16º BI Mtz)')
            ->assertSee('O CAM não serve')
            ->assertDontSee('name="cam"', false)
            ->assertDontSee('Certificado de Reservista');

        $this->post(route('membership.store'), $this->payload(['npor_proof' => null]))
            ->assertSessionHasErrors(['npor_proof' => 'Envie o comprovante de conclusão do NPOR: Certificado de Declaração de Aspirante a Oficial, diploma do NPOR ou Certidão de Situação Militar.']);
    }

    public function test_comprovante_e_identidade_chegam_ao_painel_com_rotulo(): void
    {
        $this->post(route('membership.store'), $this->payload([
            'identity' => [UploadedFile::fake()->image('rg frente.jpg'), UploadedFile::fake()->image('rg verso.jpg')],
        ]))->assertSessionHasNoErrors()->assertSessionHas('analytics_lead', 'filiacao');

        $this->assertNotNull(MembershipApplication::sole()->annual_fee_acknowledged_at);
        $documents = MembershipApplication::sole()->documents;
        $this->assertCount(3, $documents);
        $this->assertSame(['Comprovante do NPOR', 'Identidade', 'Identidade'], array_map(MembershipApplication::documentKind(...), $documents));

        $this->post(route('membership.store'), $this->payload([
            'cpf' => '111.444.777-35', 'email' => 'outro@exemplo.com',
            'identity' => array_fill(0, 3, UploadedFile::fake()->image('rg.jpg')),
        ]))->assertSessionHasErrors('identity');
    }

    public function test_situacao_militar_e_escolhida_na_lista(): void
    {
        $this->get(route('membership.create'))->assertOk()
            ->assertSee('Oficial Combatente Temporário (OCT), em serviço ativo')
            ->assertSee('<option value="Reserva de 2ª Classe (R/2)" selected>', false);

        $this->post(route('membership.store'), $this->payload(['military_situation' => 'BAIXA EM CAMPANHA']))
            ->assertSessionHasErrors('military_situation');
        $this->post(route('membership.store'), $this->payload(['military_situation' => null]))
            ->assertSessionHasErrors('military_situation');
    }

    public function test_numero_de_aluno_precisa_ser_so_digitos(): void
    {
        $this->post(route('membership.store'), $this->payload(['military_number' => '7º']))
            ->assertSessionHasErrors(['military_number' => 'Informe só o número de aluno, com até 3 dígitos (ex.: 10).']);
    }

    public function test_naturalidade_e_obrigatoria_e_endereco_e_facultativo(): void
    {
        $this->post(route('membership.store'), $this->payload(['birth_state' => null, 'birth_city' => null]))
            ->assertSessionHasErrors(['birth_state', 'birth_city']);

        $this->post(route('membership.store'), $this->payload(['state' => null, 'city' => null]))
            ->assertSessionHasNoErrors()->assertRedirect(route('membership.status'));

        $application = MembershipApplication::sole();
        $this->assertSame(['RN', 'Mossoró'], [$application->birth_state, $application->birth_city]);
        $this->assertNull($application->city);
    }

    public function test_endereco_completo_vai_do_pedido_para_o_associado(): void
    {
        $this->post(route('membership.store'), $this->payload([
            'postal_code' => '59.064-740', 'street' => 'Rua Exemplo', 'address_number' => '120',
            'address_complement' => 'Ap. 201', 'district' => 'Centro',
        ]))->assertSessionHasNoErrors();

        $application = MembershipApplication::sole();
        $this->assertSame('59064740', $application->postal_code);
        $this->assertSame('Rua Exemplo, 120, Ap. 201 · Centro · Natal/RN · CEP 59064-740', \App\Support\Address::line($application));

        $member = app(MembershipWorkflow::class)->approve($application, MemberCategory::Efetivo, null, User::factory()->create(['role' => UserRole::Admin]));
        $this->assertSame(['59064740', 'Rua Exemplo', '120', 'Ap. 201', 'Centro'], [$member->postal_code, $member->street, $member->address_number, $member->address_complement, $member->district]);

        $this->post(route('membership.store'), $this->payload(['cpf' => '111.444.777-35', 'email' => 'b@exemplo.com', 'postal_code' => '5906']))
            ->assertSessionHasErrors('postal_code');
    }

    public function test_trocar_a_foto_do_associado_guarda_a_foto_enviada_na_filiacao(): void
    {
        $this->post(route('membership.store'), $this->payload())->assertSessionHasNoErrors();
        $application = MembershipApplication::sole();
        $sent = $application->photo;
        $member = app(MembershipWorkflow::class)->approve($application, MemberCategory::Efetivo, null, null);
        $this->assertSame($sent, $member->photo);

        Storage::disk('site')->put('uploads/associados/nova.webp', 'x');
        $member->update(['photo' => 'uploads/associados/nova.webp']);

        Storage::disk('site')->assertExists($sent);
        $this->assertSame($sent, $application->fresh()->displayPhoto());

        // Uma foto que só o associado usava continua sendo apagada ao ser trocada.
        Storage::disk('site')->put('uploads/associados/outra.webp', 'y');
        $member->update(['photo' => 'uploads/associados/outra.webp']);
        Storage::disk('site')->assertMissing('uploads/associados/nova.webp');
    }

    public function test_filiacao_sem_o_arquivo_da_foto_mostra_a_foto_atual_do_associado(): void
    {
        $this->post(route('membership.store'), $this->payload())->assertSessionHasNoErrors();
        $application = MembershipApplication::sole();
        $member = app(MembershipWorkflow::class)->approve($application, MemberCategory::Efetivo, null, null);

        // Como aconteceu antes da correção: o arquivo do pedido foi apagado ao trocar a foto do associado.
        Storage::disk('site')->delete($application->photo);
        Storage::disk('site')->put('uploads/associados/nova.webp', 'x');
        $member->forceFill(['photo' => 'uploads/associados/nova.webp'])->saveQuietly();

        $application = $application->fresh();
        $this->assertSame('uploads/associados/nova.webp', $application->displayPhoto());
        $this->assertStringEndsWith('uploads/associados/nova.webp', $application->photoUrl());

        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        \Livewire\Livewire::test(\App\Filament\Resources\MembershipApplications\Pages\ListMembershipApplications::class, ['activeTab' => 'aprovadas'])
            ->assertSee('uploads/associados/nova.webp');
    }

    public function test_application_requires_npor_16bi_declaration(): void
    {
        $this->post(route('membership.store'), $this->payload(['npor_16bi' => null]))
            ->assertSessionHasErrors('npor_16bi');

        $this->assertSame(0, MembershipApplication::count());
    }

    public function test_applicant_submits_and_secretary_is_notified(): void
    {
        $this->post(route('membership.store'), $this->payload())
            ->assertRedirect(route('membership.status'))
            ->assertSessionHasNoErrors();

        $application = MembershipApplication::sole();
        $this->assertSame('52998224725', $application->cpf);
        $this->assertSame('joao@exemplo.com', $application->email);
        $this->assertNotNull($application->npor_declared_at);
        $this->assertSame(ApplicationStatus::Pendente, $application->status);
        $this->assertNotSame('Senha12345', $application->password);
        Storage::disk('private')->assertExists($application->documents[0]);
        $this->assertStringStartsWith('comprovante-npor-certificado-aspirante-', basename($application->documents[0]));
        $this->assertSame(0, User::count(), 'A conta só nasce na aprovação.');

        Mail::assertSent(MembershipUpdate::class, fn ($m) => $m->type === 'received' && $m->hasTo('joao@exemplo.com'));
        Mail::assertSent(MembershipUpdate::class, fn ($m) => $m->type === 'new');

        $this->get(route('membership.status'))->assertOk()->assertSee('Pendente');
    }

    public function test_invalid_cpf_and_duplicate_open_application_are_rejected(): void
    {
        $this->post(route('membership.store'), $this->payload(['cpf' => '111.111.111-11']))->assertSessionHasErrors('cpf');

        $this->post(route('membership.store'), $this->payload());
        $this->post(route('membership.store'), $this->payload(['email' => 'outro@exemplo.com']))->assertSessionHasErrors('cpf');
    }

    public function test_approval_creates_member_and_account_that_can_log_in(): void
    {
        $this->post(route('membership.store'), $this->payload());
        $application = MembershipApplication::sole();
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $member = app(MembershipWorkflow::class)->approve($application, MemberCategory::Efetivo, 'Bem-vindo!', $admin);

        $this->assertSame('2010-07', $member->registration);
        $this->assertSame(['RN', 'Mossoró', 'Natal'], [$member->birth_state, $member->birth_city, $member->city]);
        $this->assertSame(['Asp Of', 'Infantaria', 'Reserva de 2ª Classe (R/2)'], [$member->rank, $member->branch, $member->military_situation]);
        $this->assertSame(MemberCategory::Efetivo, $member->category);
        $this->assertSame(UserRole::Associado, $member->user->role);
        $this->assertSame(ApplicationStatus::Aprovada, $application->fresh()->status);
        Mail::assertSent(MembershipUpdate::class, fn ($m) => $m->type === 'approved');

        $this->post(route('login.store'), ['email' => 'joao@exemplo.com', 'password' => 'Senha12345'])
            ->assertRedirect(route('member.area'));
        $this->get(route('member.area'))->assertOk()->assertSee('2010-07');
    }

    public function test_closed_application_cannot_change_again(): void
    {
        $this->post(route('membership.store'), $this->payload());
        $application = MembershipApplication::sole();
        $workflow = app(MembershipWorkflow::class);
        $workflow->reject($application, 'Documentos inconsistentes.', null);

        $this->expectException(DomainException::class);
        $workflow->approve($application->fresh(), MemberCategory::Efetivo, null, null);
    }

    public function test_complementation_round_trip(): void
    {
        $this->post(route('membership.store'), $this->payload());
        $application = MembershipApplication::sole();
        app(MembershipWorkflow::class)->requestComplement($application, 'Envie o CAM legível.', null);

        $this->get(route('membership.status'))->assertSee('Envie o CAM legível.');
        $this->post(route('membership.complement'), [
            'note' => 'Segue o CAM.',
            'documents' => [UploadedFile::fake()->image('cam2.jpg')],
        ])->assertRedirect(route('membership.status'));

        $application->refresh();
        $this->assertSame(ApplicationStatus::Pendente, $application->status);
        $this->assertCount(2, $application->documents);
        $this->assertNotNull($application->complemented_at);
    }

    public function test_lookup_by_email_and_cpf(): void
    {
        $this->post(route('membership.store'), $this->payload());
        $this->flushSession();

        $this->post(route('membership.lookup'), ['email' => 'x@y.com', 'cpf' => '52998224725'])->assertSessionHasErrors('email');
        $this->post(route('membership.lookup'), ['email' => 'joao@exemplo.com', 'cpf' => '529.982.247-25'])->assertRedirect(route('membership.status'));
    }

    public function test_digital_card_issue_revoke_and_public_validation(): void
    {
        $member = Member::create(['registration' => '2010-99', 'name' => 'Maria Souza', 'cpf' => '52998224725', 'category' => 'efetivo', 'status' => 'ativo']);

        $first = DigitalCard::issueFor($member);
        $second = DigitalCard::issueFor($member);

        $this->assertSame(DigitalCardStatus::Revogada, $first->fresh()->status);
        $this->get(route('card.validate', $second->token))->assertOk()->assertSee('Carteirinha válida')->assertSee('2010-99')->assertDontSee('52998224725');
        $this->get(route('card.validate', $first->token))->assertOk()->assertSee('revogada');
        $this->get(route('card.validate', 'nada'))->assertOk()->assertSee('não encontrada');
    }

    public function test_staff_logging_in_on_the_site_is_sent_to_the_panel(): void
    {
        User::factory()->create(['email' => 'gerente@x.com', 'password' => 'Senha12345', 'role' => UserRole::Gerente]);

        $this->post(route('login.store'), ['email' => 'gerente@x.com', 'password' => 'Senha12345'])->assertRedirect('/painel/login');
        $this->assertGuest();
    }
}
