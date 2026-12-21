<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Remove o CAM (Certificado de Alistamento Militar) de associados e pedidos de filiação.
 *
 * Todo alistado recebe o CAM, então ele não mostra que a pessoa concluiu o NPOR. A comprovação
 * passa a ser o documento enviado no pedido: Certificado de Declaração de Aspirante a Oficial,
 * diploma de conclusão do NPOR ou Certidão de Situação Militar. Os números de CAM gravados são
 * apagados (perderam a finalidade, LGPD).
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['members', 'membership_applications'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('cam');
            });
        }
    }

    public function down(): void
    {
        foreach (['members', 'membership_applications'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->string('cam', 40)->nullable()->after('rg');
            });
        }
    }
};
