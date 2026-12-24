<?php

namespace App\Console\Commands;

use App\Models\Sponsor;
use App\Support\SponsorLogo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Nivela as logos de patrocinadores cadastradas antes do tratamento automático (as novas já são
 * niveladas ao salvar). Cada logo tratada ganha um arquivo novo; o original fica no servidor, para
 * voltar atrás se preciso.
 */
class NormalizeSponsorLogos extends Command
{
    protected $signature = 'patrocinadores:nivelar-logos';

    protected $description = 'Nivela as logos dos patrocinadores já cadastrados (fundo sólido, recorte e moldura padrão)';

    public function handle(): int
    {
        $disk = Storage::disk('site');
        $done = 0;

        foreach (Sponsor::query()->whereNotNull('logo')->get() as $sponsor) {
            $original = $sponsor->logo;
            if (! $disk->exists($original)) {
                $this->warn("{$sponsor->name}: arquivo da logo não encontrado ({$original}).");

                continue;
            }

            // Trata uma cópia: o normalize apaga o arquivo que recebe, e o original precisa ficar.
            $copy = dirname($original).'/nivelar-'.basename($original);
            $disk->copy($original, $copy);
            $new = SponsorLogo::normalize($copy);

            if ($new === $copy) {
                $disk->delete($copy);
                $this->warn("{$sponsor->name}: não foi possível tratar a logo; ficou como estava.");

                continue;
            }

            // Sem eventos: o tratamento já foi feito e o arquivo original não deve ser apagado.
            Sponsor::query()->whereKey($sponsor->id)->update(['logo' => $new]);
            $this->line("{$sponsor->name}: {$original} → {$new}");
            $done++;
        }

        $this->info("Logos niveladas: {$done}. Os arquivos originais continuam no servidor.");

        return self::SUCCESS;
    }
}
