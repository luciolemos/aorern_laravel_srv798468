<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Legenda das fotos da galeria: de 255 caracteres (uma linha) para texto
// com até 1.000 caracteres e quebras de linha (o limite fica no formulário).
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gallery_photos', function (Blueprint $table) {
            $table->text('caption')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('gallery_photos', function (Blueprint $table) {
            $table->string('caption')->nullable()->change();
        });
    }
};
