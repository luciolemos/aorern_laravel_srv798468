<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Hinos e canções (página /hinos-e-cancoes): letra, autores, áudio e fonte. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('songs', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 160)->unique();
            $table->string('group', 20)->index();
            $table->string('lyrics_by', 200)->nullable();
            $table->string('music_by', 200)->nullable();
            $table->text('description')->nullable();
            $table->longText('lyrics');
            $table->string('audio')->nullable();
            $table->string('audio_credit', 300)->nullable();
            $table->string('video_url')->nullable();
            $table->string('source', 500)->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};
