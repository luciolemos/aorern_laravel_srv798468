<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Turmas do NPOR do 16º BI Mtz: uma por ano de formação, ligadas aos associados pelo npor_year. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('npor_classes', function (Blueprint $table) {
            $table->id();
            $table->string('year', 4)->unique();
            $table->string('name', 120)->nullable(); // denominação ou patrono, ex.: Turma Tiradentes
            $table->string('photo')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('gallery_album_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('npor_classes');
    }
};
