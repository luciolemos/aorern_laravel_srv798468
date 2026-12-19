<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Vagas por cargo: um cargo pode ter mais de uma pessoa no mesmo mandato
 * (ex.: conselheiros fiscais e suplentes). O limite fica no cargo e é conferido
 * no formulário. Em troca, um associado só ocupa um cargo por mandato.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('board_positions', function (Blueprint $table) {
            $table->unsignedTinyInteger('seats')->default(1)->after('group');
        });

        Schema::table('board_memberships', function (Blueprint $table) {
            // Este índice também atende à chave estrangeira de board_term_id (MySQL exige um índice).
            $table->unique(['board_term_id', 'member_id']);
        });

        Schema::table('board_memberships', function (Blueprint $table) {
            $table->dropUnique(['board_term_id', 'board_position_id']);
        });
    }

    public function down(): void
    {
        Schema::table('board_memberships', function (Blueprint $table) {
            $table->unique(['board_term_id', 'board_position_id']);
        });

        Schema::table('board_memberships', function (Blueprint $table) {
            $table->dropUnique(['board_term_id', 'member_id']);
        });

        Schema::table('board_positions', function (Blueprint $table) {
            $table->dropColumn('seats');
        });
    }
};
