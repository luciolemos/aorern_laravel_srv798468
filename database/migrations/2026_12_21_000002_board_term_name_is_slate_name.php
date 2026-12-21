<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * O nome do mandato passa a ser o nome da chapa, opcional. O período ("Mandato 2025–2026") vem
 * das datas. Nomes que só repetem os anos ("Diretoria 2019 - 2020", "Mandato 2025–2027",
 * "Diretoria 2026") ficam em branco; qualquer outro nome é mantido como nome da chapa.
 */
return new class extends Migration
{
    private const ONLY_YEARS = '~^\s*(diretoria|mandato|gest[aã]o)?\s*(\d{4})(\s*(-|–|—|/|a|até)\s*\d{4})?\s*$~iu';

    public function up(): void
    {
        Schema::table('board_terms', function (Blueprint $table) {
            $table->string('name', 160)->nullable()->change();
        });

        foreach (DB::table('board_terms')->get(['id', 'name']) as $term) {
            if (preg_match(self::ONLY_YEARS, (string) $term->name)) {
                DB::table('board_terms')->where('id', $term->id)->update(['name' => null]);
            }
        }
    }

    public function down(): void
    {
        foreach (DB::table('board_terms')->whereNull('name')->get(['id', 'starts_on', 'ends_on']) as $term) {
            $start = substr((string) $term->starts_on, 0, 4);
            $end = $term->ends_on ? substr((string) $term->ends_on, 0, 4) : null;
            DB::table('board_terms')->where('id', $term->id)->update(['name' => 'Diretoria '.$start.($end && $end !== $start ? ' - '.$end : '')]);
        }

        Schema::table('board_terms', function (Blueprint $table) {
            $table->string('name', 160)->nullable(false)->change();
        });
    }
};
