<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class FinishDeployTest extends TestCase
{
    use RefreshDatabase;

    private string $revisionFile;

    private string $storage;

    protected function setUp(): void
    {
        parent::setUp();
        $this->revisionFile = base_path('REVISION');
        $this->assertFileDoesNotExist($this->revisionFile, 'Há um REVISION real na pasta do projeto; o teste não vai sobrescrevê-lo.');

        // storage/ temporário: o "down" do comando não tira do ar o site de desenvolvimento,
        // que roda nesta mesma pasta, e o state.json não fica no projeto.
        $this->storage = sys_get_temp_dir().'/aorern-deploy-test-'.uniqid();
        File::ensureDirectoryExists($this->storage.'/framework');
        $this->app->useStoragePath($this->storage);
    }

    protected function tearDown(): void
    {
        File::delete($this->revisionFile);
        File::deleteDirectory($this->storage);
        parent::tearDown();
    }

    public function test_sem_revision_nao_faz_nada(): void
    {
        $this->artisan('deploy:concluir')->expectsOutputToContain('Nada a fazer')->assertSuccessful();
        $this->assertFileDoesNotExist($this->storage.'/app/deploy/state.json');
    }

    public function test_versao_nova_e_concluida_uma_vez_e_o_site_volta_ao_ar(): void
    {
        File::put($this->revisionFile, "abc123\n2026-12-19T10:00:00Z\nproduction\n");

        $this->artisan('deploy:concluir')->expectsOutputToContain('Deploy concluído')->assertSuccessful();

        $state = json_decode(File::get($this->storage.'/app/deploy/state.json'), true);
        $this->assertSame('abc123', $state['revision']);
        $this->assertSame('ok', $state['status']);
        $this->assertFileDoesNotExist($this->storage.'/framework/down');

        // Mesma versão: não roda de novo.
        $this->artisan('deploy:concluir')->doesntExpectOutputToContain('Concluindo')->assertSuccessful();

        // Versão nova: roda.
        File::put($this->revisionFile, "def456\n");
        $this->artisan('deploy:concluir')->expectsOutputToContain('def456')->assertSuccessful();
        $this->assertSame('def456', json_decode(File::get($this->storage.'/app/deploy/state.json'), true)['revision']);
    }
}
