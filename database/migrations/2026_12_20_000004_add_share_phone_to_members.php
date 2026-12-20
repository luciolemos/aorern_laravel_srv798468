<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Consentimento próprio (LGPD) para mostrar o WhatsApp aos outros associados. Vem desligado. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $t) {
            $t->boolean('share_phone_with_members')->default(false)->after('share_with_members_at');
            $t->timestamp('share_phone_with_members_at')->nullable()->after('share_phone_with_members');
        });
    }

    public function down(): void
    {
        Schema::table('members', fn (Blueprint $t) => $t->dropColumn(['share_phone_with_members', 'share_phone_with_members_at']));
    }
};
