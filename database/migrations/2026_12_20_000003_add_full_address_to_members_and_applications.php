<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Endereço completo (facultativo): CEP, logradouro, número, complemento e bairro. */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['members', 'membership_applications'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->string('postal_code', 8)->nullable()->after('phone');
                $t->string('street', 160)->nullable()->after('postal_code');
                $t->string('address_number', 20)->nullable()->after('street');
                $t->string('address_complement', 80)->nullable()->after('address_number');
                $t->string('district', 100)->nullable()->after('address_complement');
            });
        }
    }

    public function down(): void
    {
        foreach (['members', 'membership_applications'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn(['postal_code', 'street', 'address_number', 'address_complement', 'district']));
        }
    }
};
