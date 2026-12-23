<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Lembretes de anuidade já enviados (um por associado, ano e etapa), para não repetir. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('annual_fee_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('year');
            $table->string('stage', 10);
            $table->timestamp('sent_at');
            $table->unique(['member_id', 'year', 'stage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annual_fee_reminders');
    }
};
