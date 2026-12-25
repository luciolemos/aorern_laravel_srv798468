<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Ano do álbum da galeria (ordem, selo e filtro do site). Preenchido uma vez com o que já se sabia:
 * o ano da turma que usa o álbum ou, senão, o ano no começo do nome ("2010 - Turma ...").
 * Só acrescenta: nenhum dado existente é alterado.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gallery_albums', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->nullable()->after('event_date');
        });

        $this->fill();
    }

    public function fill(): void
    {
        $classYears = DB::table('npor_classes')->whereNotNull('gallery_album_id')->pluck('year', 'gallery_album_id');

        DB::table('gallery_albums')->whereNull('year')->orderBy('id')->get(['id', 'name'])->each(function ($album) use ($classYears) {
            $year = $classYears[$album->id] ?? (preg_match('/^\s*(\d{4})\b/', $album->name, $m) ? $m[1] : null);
            if ($year !== null && (int) $year >= 1900 && (int) $year <= 2100) {
                DB::table('gallery_albums')->where('id', $album->id)->update(['year' => (int) $year]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('gallery_albums', function (Blueprint $table) {
            $table->dropColumn('year');
        });
    }
};
