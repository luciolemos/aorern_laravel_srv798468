<?php

namespace Tests\Feature;

use App\Enums\DocumentVisibility;
use App\Enums\UserRole;
use App\Filament\Resources\DocumentFolders\Pages\ManageDocumentFolders;
use App\Filament\Resources\Documents\Pages\ManageDocuments;
use App\Models\AuditLog;
use App\Models\Document;
use App\Models\DocumentFolder;
use App\Models\Member;
use App\Models\User;
use App\Services\SiteAssistant;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class DocumentsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('private');
        Storage::fake('site');
        Storage::fake('local');
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']);
    }

    private function associate(string $status = 'ativo'): User
    {
        static $cpfs = ['52998224725', '11144477735', '12345678909', '98765432100'];
        $user = User::factory()->create(['role' => UserRole::Associado]);
        Member::create([
            'cpf' => array_shift($cpfs), 'user_id' => $user->id, 'registration' => '2010-0'.$user->id, 'name' => 'Associado de Teste '.$user->id,
            'npor_year' => '2010', 'status' => $status, 'category' => 'efetivo',
        ]);

        return $user;
    }

    private function document(string $title, DocumentVisibility $visibility, array $attributes = []): Document
    {
        $path = Document::DIRECTORY.'/'.str($title)->slug().'.pdf';
        Storage::disk('private')->put($path, '%PDF-1.4 conteúdo de '.$title);

        return Document::create([
            'title' => $title, 'slug' => (string) str($title)->slug(), 'visibility' => $visibility,
            'document_folder_id' => DocumentFolder::where('name', 'Atas')->value('id'),
            'file' => $path, 'published_on' => '2025-03-10', ...$attributes,
        ]);
    }

    public function test_migracao_converte_tipos_em_pastas_e_tira_o_arquivo_da_pasta_publica(): void
    {
        $migration = require database_path('migrations/2026_12_21_000001_document_folders_and_visibility.php');
        $migration->down();

        Storage::disk('site')->put('uploads/documentos/estatuto.pdf', '%PDF estatuto');
        DB::table('documents')->insert([
            ['title' => 'Estatuto', 'slug' => 'estatuto', 'type' => 'estatuto', 'status' => 'published', 'file' => 'uploads/documentos/estatuto.pdf', 'external_url' => null],
            ['title' => 'Ata rascunho', 'slug' => 'ata-rascunho', 'type' => 'ata', 'status' => 'draft', 'file' => null, 'external_url' => 'https://exemplo.org/ata'],
        ]);

        $migration->up();

        $estatuto = Document::where('slug', 'estatuto')->first();
        $this->assertSame('Estatuto e regimentos', $estatuto->folder->name);
        $this->assertSame(DocumentVisibility::Public, $estatuto->visibility);
        $this->assertSame('documentos/estatuto.pdf', $estatuto->file);
        $this->assertSame(13, $estatuto->file_size);
        Storage::disk('private')->assertExists('documentos/estatuto.pdf');
        Storage::disk('site')->assertMissing('uploads/documentos/estatuto.pdf');

        $ata = Document::where('slug', 'ata-rascunho')->first();
        $this->assertSame('Atas', $ata->folder->name);
        $this->assertSame(DocumentVisibility::Hidden, $ata->visibility);
        $this->assertSame(8, DocumentFolder::count());
    }

    public function test_pagina_mostra_so_os_publicos_agrupados_com_filtros(): void
    {
        $this->document('Ata da assembleia de 2025', DocumentVisibility::Public);
        $this->document('Ata da assembleia de 2024', DocumentVisibility::Public, ['published_on' => '2024-12-10']);
        $this->document('Ata reservada', DocumentVisibility::Members);
        $this->document('Rascunho do regimento', DocumentVisibility::Hidden);
        Document::create(['title' => 'Estatuto no cartório', 'slug' => 'estatuto-cartorio', 'visibility' => DocumentVisibility::Public,
            'document_folder_id' => DocumentFolder::where('name', 'Estatuto e regimentos')->value('id'), 'external_url' => 'https://exemplo.org/estatuto']);

        $this->get(route('institutional.documents'))->assertOk()
            ->assertSeeInOrder(['Estatuto e regimentos', 'Estatuto no cartório', 'Atas', 'Ata da assembleia de 2025', 'Ata da assembleia de 2024'])
            ->assertSee('data-link-search', false)
            ->assertSee('data-link-select="year"', false)
            ->assertSee('data-link-select="format"', false)
            ->assertSee('PDF · 1 KB · 10/03/2025')
            ->assertSee(route('documents.file', 'ata-da-assembleia-de-2025'))
            ->assertDontSee('Ata reservada')
            ->assertDontSee('Rascunho do regimento')
            ->assertDontSee('Ofícios'); // pasta sem documento visível
    }

    public function test_arquivo_publico_abre_para_qualquer_pessoa(): void
    {
        $this->document('Estatuto social', DocumentVisibility::Public);

        $response = $this->get(route('documents.file', 'estatuto-social'))->assertOk();
        $this->assertStringContainsString('filename="estatuto-social.pdf"', $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('conteúdo de Estatuto social', $response->streamedContent());
    }

    public function test_arquivo_so_de_associados_pede_login_e_associado_ativo(): void
    {
        $this->document('Ata reservada', DocumentVisibility::Members);
        $url = route('documents.file', 'ata-reservada');

        $this->get($url)->assertRedirect(route('login'));
        $this->actingAs($this->associate('licenciado'))->get($url)->assertForbidden();
        $this->actingAs($this->associate())->get($url)->assertOk()->assertHeader('X-Robots-Tag', 'noindex');
        $this->actingAs($this->admin())->get($url)->assertOk();
    }

    public function test_arquivo_oculto_so_abre_para_a_equipe(): void
    {
        $this->document('Rascunho do regimento', DocumentVisibility::Hidden);
        $url = route('documents.file', 'rascunho-do-regimento');

        $this->get($url)->assertNotFound();
        $this->actingAs($this->associate())->get($url)->assertNotFound();
        $this->actingAs($this->admin())->get($url)->assertOk();
    }

    public function test_area_do_associado_mostra_os_documentos_reservados(): void
    {
        $this->document('Ata reservada', DocumentVisibility::Members);
        $this->document('Estatuto social', DocumentVisibility::Public);

        $this->actingAs($this->associate())->get(route('member.documents'))->assertOk()
            ->assertSee('Ata reservada')
            ->assertDontSee('Estatuto social');
        $this->get(route('member.area'))->assertSee(route('member.documents'));

        $this->actingAs($this->associate('licenciado'))->get(route('member.documents'))->assertForbidden();
        $this->get(route('member.area'))->assertOk()->assertDontSee(route('member.documents'));
    }

    public function test_painel_envia_arquivo_para_a_pasta_privada(): void
    {
        $this->actingAs($this->admin());
        $folder = DocumentFolder::where('name', 'Atas')->first();

        Livewire::test(ManageDocuments::class)
            ->callAction('create', [
                'title' => 'Ata de posse', 'slug' => 'ata-de-posse', 'document_folder_id' => $folder->id,
                'file' => UploadedFile::fake()->createWithContent('Ata de Posse.pdf', "%PDF-1.4\n".str_repeat('0', 2 * 1024 * 1024)),
                'visibility' => DocumentVisibility::Members->value, 'published_on' => '2026-01-15',
            ])
            ->assertHasNoActionErrors();

        $document = Document::where('slug', 'ata-de-posse')->first();
        $this->assertMatchesRegularExpression('~^documentos/ata-de-posse-[a-z0-9]{6}\.pdf$~', $document->file);
        Storage::disk('private')->assertExists($document->file);
        $this->assertSame(2 * 1024 * 1024 + 9, $document->file_size);
        $this->assertSame('2,0 MB', $document->humanSize());
        $this->assertTrue(AuditLog::where('action', 'document.created')->exists());

        $old = $document->file;
        $document->update(['file' => null, 'external_url' => 'https://exemplo.org/ata']);
        Storage::disk('private')->assertMissing($old);
        $this->assertNull($document->fresh()->file_size);
    }

    public function test_pasta_com_documentos_nao_e_excluida(): void
    {
        $this->actingAs($this->admin());
        $this->document('Ata reservada', DocumentVisibility::Members);
        $atas = DocumentFolder::where('name', 'Atas')->first();
        $oficios = DocumentFolder::where('name', 'Ofícios')->first();

        Livewire::test(ManageDocumentFolders::class)
            ->callAction(TestAction::make('delete')->table($atas))
            ->callAction(TestAction::make('delete')->table($oficios));

        $this->assertModelExists($atas);
        $this->assertModelMissing($oficios);
    }

    public function test_guardiao_conhece_so_os_documentos_publicos(): void
    {
        $this->document('Estatuto social', DocumentVisibility::Public);
        $this->document('Ata reservada', DocumentVisibility::Members);

        $instructions = (new SiteAssistant)->instructions();

        $this->assertStringContainsString('- Estatuto social (Atas, 10/03/2025)', $instructions);
        $this->assertStringNotContainsString('Ata reservada', $instructions);
        $this->assertStringContainsString(route('member.area'), $instructions);
    }
}
