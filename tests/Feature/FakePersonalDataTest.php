<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FakePersonalDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('site');
        Storage::fake('private');
    }

    public function test_troca_os_dados_pessoais_e_preserva_a_equipe(): void
    {
        $staff = User::factory()->create(['role' => UserRole::Admin, 'name' => 'Pessoa da Equipe', 'email' => 'equipe@example.org']);
        $account = User::factory()->create(['role' => UserRole::Associado, 'email' => 'real@example.org']);
        Storage::disk('site')->put('uploads/associados/foto.webp', 'foto');
        $member = Member::create([
            'user_id' => $account->id, 'registration' => '2010-07', 'name' => 'NOME VERDADEIRO', 'war_name' => 'VERDADEIRO',
            'cpf' => '52998224725', 'rg' => '1234567', 'email' => 'real@example.org', 'phone' => '84988887777',
            'mother_name' => 'MÃE VERDADEIRA', 'photo' => 'uploads/associados/foto.webp',
            'npor_year' => '2010', 'npor_class' => 'Turma Alfa', 'military_number' => '7', 'rank' => 'Asp Of', 'status' => 'ativo',
        ]);
        Storage::disk('private')->put('filiacao/2026/12/abc/rg.png', 'rg');
        Storage::disk('site')->put('uploads/filiacao/foto.webp', 'foto');
        DB::table('membership_applications')->insert([
            'name' => 'NOME VERDADEIRO', 'email' => 'real@example.org', 'password' => 'x', 'cpf' => '52998224725',
            'rg' => '1234567', 'cam' => '7654321', 'birth_date' => '1980-01-01', 'phone' => '84988887777', 'city' => 'Natal', 'state' => 'RN',
            'npor_year' => '2010', 'military_number' => '7', 'war_name' => 'VERDADEIRO', 'rank' => 'Asp Of', 'branch' => 'Infantaria',
            'photo' => 'uploads/filiacao/foto.webp', 'terms_accepted_at' => now(),
            'documents' => json_encode(['filiacao/2026/12/abc/rg.png']), 'status' => 'approved', 'member_id' => $member->id,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('digital_cards')->insert([
            'member_id' => $member->id, 'number' => 1, 'code' => 'ABC', 'token' => 'tok', 'status' => 'active',
            'issued_at' => now(), 'snapshot' => json_encode(['name' => 'NOME VERDADEIRO', 'registration' => '2010-07', 'npor_year' => '2010']),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('audit_logs')->insert(['action' => 'member.viewed', 'subject_type' => Member::class, 'subject_id' => $member->id, 'subject_label' => 'NOME VERDADEIRO', 'created_at' => now()]);

        $this->artisan('dados:ficticios', ['--force' => true])->assertSuccessful();

        $member->refresh();
        $this->assertNotSame('NOME VERDADEIRO', $member->name);
        $this->assertNotSame('52998224725', $member->cpf);
        $this->assertStringEndsWith('@example.com', $member->email);
        $this->assertNull($member->photo);
        Storage::disk('site')->assertMissing('uploads/associados/foto.webp');
        $this->assertSame(['2010', 'Turma Alfa', 'Asp Of'], [$member->npor_year, $member->npor_class, $member->rank]);
        $this->assertSame(Member::registrationBase('2010', $member->military_number), $member->registration);

        $application = DB::table('membership_applications')->first();
        $this->assertSame($member->name, $application->name);
        $this->assertSame([$member->cpf, $member->military_number], [$application->cpf, $application->military_number]);
        $this->assertSame('images/brand/aorern-icone.svg', $application->photo);
        Storage::disk('site')->assertMissing('uploads/filiacao/foto.webp');
        $this->assertSame(['filiacao/ficticio/documento-ficticio.pdf'], json_decode($application->documents, true));
        Storage::disk('private')->assertMissing('filiacao/2026/12/abc/rg.png');
        $this->assertStringStartsWith('%PDF', Storage::disk('private')->get('filiacao/ficticio/documento-ficticio.pdf'));

        $snapshot = json_decode(DB::table('digital_cards')->value('snapshot'), true);
        $this->assertSame([$member->name, $member->registration], [$snapshot['name'], $snapshot['registration']]);
        $this->assertSame($member->name, AuditLog::first()->subject_label);

        $this->assertStringEndsWith('@example.com', $account->fresh()->email);
        $this->assertSame(['Pessoa da Equipe', 'equipe@example.org'], [$staff->fresh()->name, $staff->fresh()->email]);
        $this->assertSame(0, DB::table('members')->where('name', 'like', '%VERDADEIR%')->orWhere('mother_name', 'like', '%VERDADEIR%')->count());
    }

    public function test_recusa_na_producao(): void
    {
        Member::create(['registration' => '2010-07', 'name' => 'NOME VERDADEIRO', 'cpf' => '52998224725', 'status' => 'ativo']);
        $this->app['env'] = 'production';

        $this->artisan('dados:ficticios', ['--force' => true])->assertFailed();

        $this->assertSame('NOME VERDADEIRO', Member::first()->name);
    }
}
