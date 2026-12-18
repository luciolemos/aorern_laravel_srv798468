<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Consentimento do associado para aparecer aos outros associados logados
 * (aniversariantes do mês e "Minha turma"). Desligado por padrão (LGPD);
 * share_with_members_at guarda quando ele ligou.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->boolean('share_with_members')->default(false)->after('status');
            $table->timestamp('share_with_members_at')->nullable()->after('share_with_members');
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn(['share_with_members', 'share_with_members_at']);
        });
    }
};
