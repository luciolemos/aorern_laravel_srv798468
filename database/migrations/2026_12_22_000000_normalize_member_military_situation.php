<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * "Situação militar" deixa de ser texto livre e vira lista (config/site.php, military_situations).
 * Ajusta só as fichas dos associados; os pedidos de filiação guardam o que o candidato enviou.
 *
 * - reserva, R/2, 2ª classe, não remunerada, licenciado → Reserva de 2ª Classe (R/2);
 * - OCT, temporário, convocado, serviço ativo → Oficial Combatente Temporário (OCT);
 * - qualquer outro texto → Outra situação, com o texto original nas observações internas.
 */
return new class extends Migration
{
    private const R2 = 'Reserva de 2ª Classe (R/2)';

    private const OCT = 'Oficial Combatente Temporário (OCT), em serviço ativo';

    private const OTHER = 'Outra situação';

    public function up(): void
    {
        foreach (DB::table('members')->whereNotNull('military_situation')->where('military_situation', '!=', '')->get(['id', 'military_situation', 'notes']) as $member) {
            $value = trim($member->military_situation);
            if (in_array($value, [self::R2, self::OCT, self::OTHER], true)) {
                continue;
            }

            $plain = mb_strtolower($value);
            $mapped = match (true) {
                (bool) preg_match('~reserva|r\s*/?\s*2\b|2\s*[ªao]?\s*classe|n[aã]o\s+remunerad|licenciad~u', $plain) => self::R2,
                (bool) preg_match('~\boct\b|tempor[aá]ri|convocad|servi[cç]o\s+ativo~u', $plain) => self::OCT,
                default => self::OTHER,
            };

            $update = ['military_situation' => $mapped];
            if ($mapped === self::OTHER) {
                $update['notes'] = trim(($member->notes ? $member->notes."\n\n" : '').'Situação militar informada antes da lista de opções: '.$value);
            }

            DB::table('members')->where('id', $member->id)->update($update);
        }
    }

    public function down(): void
    {
        // Sem volta: o texto original dos casos "Outra situação" ficou nas observações.
    }
};
