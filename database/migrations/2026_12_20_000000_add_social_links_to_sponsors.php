<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Redes sociais dos patrocinadores, para quem não tem site: cada uma vira um botão no site. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sponsors', function (Blueprint $table) {
            $table->string('facebook', 255)->nullable()->after('instagram');
            $table->string('linkedin', 255)->nullable()->after('facebook');
            $table->string('tiktok', 255)->nullable()->after('linkedin');
            $table->string('youtube', 255)->nullable()->after('tiktok');
        });
    }

    public function down(): void
    {
        Schema::table('sponsors', function (Blueprint $table) {
            $table->dropColumn(['facebook', 'linkedin', 'tiktok', 'youtube']);
        });
    }
};
