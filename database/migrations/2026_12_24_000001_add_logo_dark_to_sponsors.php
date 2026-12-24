<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Fundo da logo no site: claro (padrão) ou escuro, para logos brancas ou feitas para fundo escuro. */
    public function up(): void
    {
        Schema::table('sponsors', function (Blueprint $table) {
            $table->boolean('logo_dark')->default(false)->after('logo');
        });
    }

    public function down(): void
    {
        Schema::table('sponsors', function (Blueprint $table) {
            $table->dropColumn('logo_dark');
        });
    }
};
