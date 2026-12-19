<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Conclui um deploy na Hostinger, que só recebe os arquivos (sem git nem composer no servidor).
 *
 * O pacote de deploy (gerado pela GitHub Action) traz o arquivo REVISION com o commit.
 * A Action roda este comando logo depois do envio (deploy/hostinger/ssh-deploy.sh); o
 * agendador também o chama a cada minuto, como reserva. Quando o REVISION muda, ele roda as
 * migrações e refaz os caches, com o site em manutenção durante o processo. O resultado fica
 * em storage/app/deploy/state.json e no log. Se falhar, não tenta de novo sozinho: corrija e
 * publique outra versão, ou rode "php artisan deploy:concluir --force".
 *
 * Sem config:cache: o bootstrap/app.php lê TRUSTED_PROXIES direto do .env.
 */
class FinishDeploy extends Command
{
    protected $signature = 'deploy:concluir {--force : Roda de novo mesmo se esta versão já foi concluída ou falhou}';

    protected $description = 'Roda migrações e refaz os caches quando chega uma versão nova pelo deploy da Hostinger';

    public function handle(): int
    {
        $revisionFile = base_path('REVISION');

        if (! File::exists($revisionFile)) {
            $this->line('Sem arquivo REVISION: esta instalação não veio do pacote de deploy. Nada a fazer.');

            return self::SUCCESS;
        }

        $revision = trim((string) strtok(File::get($revisionFile), "\n"));
        $state = $this->state();

        if (! $this->option('force') && ($state['revision'] ?? null) === $revision) {
            return self::SUCCESS;
        }

        $this->info("Concluindo o deploy da versão {$revision}…");
        $this->call('down', ['--retry' => 30]);

        try {
            $this->callOrFail('migrate', ['--force' => true]);
            $this->callOrFail('optimize:clear');
            $this->callOrFail('route:cache');
            $this->callOrFail('view:cache');
        } catch (Throwable $exception) {
            $this->saveState($revision, 'failed', $exception->getMessage());
            Log::error('Deploy não concluído', ['revision' => $revision, 'error' => $exception->getMessage()]);
            $this->error('Falhou: '.$exception->getMessage());

            return self::FAILURE;
        } finally {
            $this->call('up');
        }

        $this->saveState($revision, 'ok');
        Log::info('Deploy concluído', ['revision' => $revision]);
        $this->info('Deploy concluído.');

        return self::SUCCESS;
    }

    /**
     * @param  array<string, mixed>  $arguments
     */
    private function callOrFail(string $command, array $arguments = []): void
    {
        if ($this->call($command, $arguments) !== self::SUCCESS) {
            throw new \RuntimeException("O comando {$command} terminou com erro.");
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function state(): array
    {
        $path = $this->statePath();

        return File::exists($path) ? (array) json_decode(File::get($path), true) : [];
    }

    private function saveState(string $revision, string $status, ?string $error = null): void
    {
        File::ensureDirectoryExists(dirname($this->statePath()));
        File::put($this->statePath(), json_encode([
            'revision' => $revision,
            'status' => $status,
            'error' => $error,
            'finished_at' => now()->toIso8601String(),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    private function statePath(): string
    {
        return storage_path('app/deploy/state.json');
    }
}
