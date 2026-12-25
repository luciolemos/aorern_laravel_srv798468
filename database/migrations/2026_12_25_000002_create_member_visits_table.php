<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Dias em que cada associado usou a área do associado: uma linha por associado e dia, sem páginas,
 * horários nem IP. Apagadas depois de 12 meses (MemberVisit::prunable).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->date('visited_on');
            $table->unique(['member_id', 'visited_on']);
            $table->index('visited_on');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_visits');
    }
};
