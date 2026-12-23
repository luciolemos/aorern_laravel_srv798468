<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Provisório saiu das categorias (não existe no estatuto, Art. 8): o padrão passa a ser Efetivo.
 * Não mexe nos cadastros que já estão como Provisório ou Veterano: a equipe escolhe a categoria
 * de cada um no painel (o filtro de categoria mostra os que faltam).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', fn (Blueprint $table) => $table->string('category', 20)->default('efetivo')->change());
        Schema::table('membership_applications', fn (Blueprint $table) => $table->string('category', 20)->default('efetivo')->change());
    }

    public function down(): void
    {
        Schema::table('members', fn (Blueprint $table) => $table->string('category', 20)->default('provisorio')->change());
        Schema::table('membership_applications', fn (Blueprint $table) => $table->string('category', 20)->default('provisorio')->change());
    }
};
