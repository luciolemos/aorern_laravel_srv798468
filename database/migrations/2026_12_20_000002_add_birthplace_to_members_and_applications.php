<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Naturalidade (UF e cidade de nascimento), separada do endereço (city/state).
 * Fica vazia nos cadastros antigos: o formulário de filiação passa a pedi-la.
 * O endereço do pedido de filiação passa a ser facultativo.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['members', 'membership_applications'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->string('birth_state', 2)->nullable()->after('birth_date');
                $t->string('birth_city', 120)->nullable()->after('birth_state');
            });
        }

        Schema::table('membership_applications', function (Blueprint $t) {
            $t->string('city', 120)->nullable()->change();
            $t->string('state', 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        foreach (['members', 'membership_applications'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn(['birth_state', 'birth_city']));
        }
    }
};
