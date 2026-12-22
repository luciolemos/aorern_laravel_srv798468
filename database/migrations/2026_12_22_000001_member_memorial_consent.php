<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Carômetro "in memoriam": a secretaria pode mostrar no carômetro o associado falecido que não
 * autorizou em vida, com o consentimento da família (quem autorizou em vida já aparece).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->boolean('memorial_consent')->default(false)->after('share_phone_with_members_at');
            $table->timestamp('memorial_consent_at')->nullable()->after('memorial_consent');
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn(['memorial_consent', 'memorial_consent_at']);
        });
    }
};
