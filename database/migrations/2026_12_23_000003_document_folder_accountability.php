<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Pasta de prestação de contas: os documentos dela aparecem no card "Prestação de contas" da área do associado. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('document_folders', fn (Blueprint $table) => $table->boolean('accountability')->default(false)->after('name'));
    }

    public function down(): void
    {
        Schema::table('document_folders', fn (Blueprint $table) => $table->dropColumn('accountability'));
    }
};
