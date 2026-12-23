<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Estatuto Social em texto, editável no painel, com versões (uma por reforma aprovada).
 * Entra como rascunho a transcrição do Estatuto de 2015: a administração confere e publica.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statute_versions', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->longText('body');
            $table->date('approved_on')->nullable();
            $table->date('registered_on')->nullable();
            $table->string('registry', 255)->nullable();
            $table->foreignId('document_id')->nullable()->constrained()->nullOnDelete();
            $table->text('change_summary')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        $file = database_path('data/estatuto-2015.md');
        if (is_file($file)) {
            DB::table('statute_versions')->insert([
                'title' => 'Estatuto Social de 2015',
                'body' => file_get_contents($file),
                'approved_on' => '2015-08-05',
                'registered_on' => '2016-08-26',
                'registry' => '2º Ofício de Notas – Registro Civil de Pessoas Jurídicas de Natal/RN, nº 9854',
                'change_summary' => 'Transcrição do Estatuto registrado em 2016, feita a partir do PDF digitalizado. Conferir com o original antes de publicar.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('statute_versions');
    }
};
