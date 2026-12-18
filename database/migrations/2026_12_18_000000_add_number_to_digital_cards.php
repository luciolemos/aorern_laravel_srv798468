<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Número de série da carteirinha (000001-AORE/RN): identifica o documento, não a pessoa.
 * Cada emissão recebe o próximo número, que nunca é reaproveitado. As carteirinhas já
 * emitidas são numeradas pela ordem de emissão; o "code" passa a guardar o número formatado.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('digital_cards', function (Blueprint $table) {
            $table->unsignedInteger('number')->nullable()->unique()->after('member_id');
        });

        $n = 0;
        foreach (DB::table('digital_cards')->orderBy('issued_at')->orderBy('id')->pluck('id') as $id) {
            $n++;
            DB::table('digital_cards')->where('id', $id)->update([
                'number' => $n,
                'code' => str_pad((string) $n, 6, '0', STR_PAD_LEFT).'-AORE/RN',
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('digital_cards', function (Blueprint $table) {
            $table->dropUnique(['number']);
            $table->dropColumn('number');
        });
    }
};
