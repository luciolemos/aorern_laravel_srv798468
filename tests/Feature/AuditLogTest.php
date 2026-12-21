<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use LogicException;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    private function staff(UserRole $role = UserRole::Admin): User
    {
        return User::factory()->create(['role' => $role, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']);
    }

    public function test_alteracao_da_equipe_registra_antes_e_depois_sem_expor_dados_pessoais(): void
    {
        $member = Member::create(['registration' => '2010-10', 'name' => 'ANA', 'cpf' => '52998224725', 'status' => 'ativo']);
        $this->actingAs($this->staff(UserRole::Gerente));

        $member->update(['status' => 'licenciado', 'cpf' => '11144477735']);

        $log = AuditLog::where('action', 'member.updated')->sole();
        $this->assertSame('Alterou associado', $log->label());
        $this->assertSame('ANA', $log->subject_label);
        $this->assertContains('situação: Ativo → Licenciado', $log->changeLines());
        $this->assertContains('CPF', $log->changeLines());
        $this->assertStringNotContainsString('11144477735', json_encode($log->details));
        $this->assertStringNotContainsString('52998224725', json_encode($log->details));
    }

    public function test_publico_e_associado_nao_entram_no_historico(): void
    {
        Member::create(['registration' => '2010-11', 'name' => 'SEM LOGIN', 'cpf' => '52998224725']);

        $this->actingAs(User::factory()->create(['role' => UserRole::Associado]));
        Post::create(['title' => 'X', 'slug' => 'x', 'body' => '<p>x</p>']);

        $this->assertSame(0, AuditLog::count());
    }

    public function test_acoes_com_nome_proprio(): void
    {
        $admin = $this->staff();
        $this->actingAs($admin);

        $application = MembershipApplication::forceCreate([
            'name' => 'Carlos', 'email' => 'c@x.com', 'password' => Hash::make('Senha12345'), 'cpf' => '52998224725',
            'rg' => '1', 'cam' => '2', 'birth_date' => '1990-01-01', 'phone' => '84999999999', 'city' => 'Natal', 'state' => 'RN',
            'npor_year' => '2012', 'military_number' => '15', 'war_name' => 'Pereira', 'rank' => 'Asp Of', 'branch' => 'Infantaria',
            'photo' => 'uploads/filiacao/x.webp', 'documents' => [], 'terms_accepted_at' => now(), 'status' => ApplicationStatus::Pendente,
        ]);
        $application->update(['status' => ApplicationStatus::Aprovada]);

        $post = Post::create(['title' => 'Formatura', 'slug' => 'formatura', 'body' => '<p>x</p>']);
        $post->update(['status' => 'published', 'published_at' => now()]);

        $other = $this->staff(UserRole::Operador);
        $other->forceFill(['app_authentication_secret' => null, 'app_authentication_recovery_codes' => null])->save();

        $labels = AuditLog::orderBy('id')->get()->map->label()->all();
        $this->assertContains('Aprovou a filiação', $labels);
        $this->assertContains('Publicou notícia', $labels);
        $this->assertContains('Zerou a verificação em duas etapas do usuário', $labels);
        $this->assertTrue(AuditLog::where('action', 'user.two_factor_reset')->sole()->isAlert());
    }

    public function test_entradas_e_tentativas_recusadas(): void
    {
        $admin = $this->staff();
        event(new \Illuminate\Auth\Events\Login('web', $admin, false));
        event(new Failed('web', null, ['email' => 'alguem@x.com', 'password' => 'errada']));

        $this->assertSame(['login.success', 'login.failed'], AuditLog::orderBy('id')->pluck('action')->all());
        $failed = AuditLog::where('action', 'login.failed')->sole();
        $this->assertTrue($failed->isAlert());
        $this->assertContains('e-mail informado: alguem@x.com', $failed->changeLines());
        $this->assertStringNotContainsString('errada', json_encode($failed->details));
    }

    public function test_registro_nao_pode_ser_editado_nem_apagado(): void
    {
        $log = AuditLog::record('login.success', user: $this->staff());

        $this->expectException(LogicException::class);
        $log->update(['action' => 'outra']);
    }

    public function test_so_administrador_ve_o_historico_e_abrir_ficha_fica_registrado(): void
    {
        $member = Member::create(['registration' => '2010-10', 'name' => 'ANA', 'cpf' => '52998224725']);
        $admin = $this->staff();

        $this->actingAs($admin)->get('/painel/associados/'.$member->id)->assertOk();
        $this->assertSame('Abriu a ficha do associado', AuditLog::where('action', 'member.viewed')->sole()->label());

        $this->get('/painel/historico')->assertOk()
            ->assertSee('Histórico de atividades')
            ->assertSee('Abriu a ficha do associado')
            ->assertSee('ANA');

        $this->actingAs($this->staff(UserRole::Gerente))->get('/painel/historico')->assertForbidden();
    }

    public function test_filtro_separa_noticias_memoria_e_site_como_no_menu(): void
    {
        foreach (['post.updated', 'post_category.created', 'gallery_photo.deleted', 'document_folder.created', 'npor_class.updated', 'useful_link.created', 'contact_message.replied', 'sponsor.updated'] as $action) {
            DB::table('audit_logs')->insert(['action' => $action, 'created_at' => now()]);
        }
        $actions = fn (string $category) => AuditLog::inCategory($category)->orderBy('action')->pluck('action')->all();

        $this->assertSame(['post.updated', 'post_category.created'], $actions('noticias'));
        $this->assertSame(['document_folder.created', 'gallery_photo.deleted', 'npor_class.updated'], $actions('memoria'));
        $this->assertSame(['contact_message.replied', 'sponsor.updated', 'useful_link.created'], $actions('site'));
    }

    public function test_todo_tipo_de_registro_cai_em_alguma_categoria_do_filtro(): void
    {
        $prefixes = collect(AuditLog::CATEGORIES)->flatMap(fn ($category) => $category['actions']);

        foreach (array_keys(AuditLog::SUBJECTS) as $subject) {
            $this->assertContains($subject.'.', $prefixes, "O tipo {$subject} não está em nenhuma categoria do filtro.");
        }
    }
}
