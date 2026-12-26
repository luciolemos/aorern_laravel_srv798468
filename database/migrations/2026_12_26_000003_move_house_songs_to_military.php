<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** O grupo "Canções do NPOR e da AORE/RN" saiu: o que tiver sido cadastrado nele passa para "Canções militares". */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('songs')->where('group', 'casa')->update(['group' => 'militar']);
    }

    public function down(): void
    {
        // Sem volta: não há como saber quais eram do grupo antigo.
    }
};
