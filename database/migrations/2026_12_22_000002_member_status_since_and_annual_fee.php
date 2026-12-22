<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Preparação do controle financeiro, seguindo o Estatuto Social:
 * - members.status_since: desde quando o associado está na situação atual (ativo, licenciado,
 *   desligado, falecido). É a data em que a cobrança da anuidade começa ou para.
 * - membership_applications.annual_fee_acknowledged_at: quando o candidato declarou ciência da
 *   anuidade no formulário de filiação.
 * Quem paga e quem é isento vem da categoria (MemberCategory::annualFee), sem coluna própria.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->date('status_since')->nullable()->after('status');
        });

        Schema::table('membership_applications', function (Blueprint $table) {
            $table->timestamp('annual_fee_acknowledged_at')->nullable()->after('terms_accepted_at');
        });

        // Ativos: na situação desde a filiação. Os demais ficam em branco para a secretaria informar.
        DB::table('members')->where('status', 'ativo')
            ->update(['status_since' => DB::raw('COALESCE(joined_on, DATE(created_at))')]);
    }

    public function down(): void
    {
        Schema::table('members', fn (Blueprint $table) => $table->dropColumn('status_since'));
        Schema::table('membership_applications', fn (Blueprint $table) => $table->dropColumn('annual_fee_acknowledged_at'));
    }
};
