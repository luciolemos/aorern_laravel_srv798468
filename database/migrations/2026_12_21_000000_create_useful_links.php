<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Links úteis passam a ser cadastrados no painel, em grupos.
 * Já entram os 6 links que estavam fixos em config/institutional.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('link_groups', function (Blueprint $t) {
            $t->id();
            $t->string('name', 80);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('useful_links', function (Blueprint $t) {
            $t->id();
            $t->foreignId('link_group_id')->constrained()->restrictOnDelete();
            $t->string('title', 160);
            $t->string('url', 255);
            $t->string('description', 300)->nullable();
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        $now = now();
        $groups = [
            'AORE/RN' => [
                ['Portal Institucional AORE/RN', '/', 'Canal principal de comunicação institucional da associação.'],
            ],
            'Exército e Defesa' => [
                ['Exército Brasileiro', 'https://www.eb.mil.br', 'Portal oficial do Exército Brasileiro e referências institucionais nacionais.'],
                ['16º Batalhão de Infantaria Motorizado', 'https://www.instagram.com/16bimtz/', 'Referência à organização militar vinculada ao ambiente institucional da AORE/RN.'],
                ['Ministério da Defesa', 'https://www.gov.br/defesa/pt-br', 'Informações institucionais e normativas relacionadas à Defesa Nacional.'],
            ],
            'Governo e serviços' => [
                ['Governo Federal', 'https://www.gov.br', 'Acesso a serviços públicos, legislações e informações oficiais.'],
                ['Portal da Transparência', 'https://portaldatransparencia.gov.br', 'Consulta pública a dados e informações de transparência governamental.'],
            ],
        ];

        $groupSort = 0;
        $linkSort = 0;
        foreach ($groups as $name => $links) {
            $groupId = DB::table('link_groups')->insertGetId(['name' => $name, 'sort' => ++$groupSort, 'created_at' => $now, 'updated_at' => $now]);

            foreach ($links as [$title, $url, $description]) {
                DB::table('useful_links')->insert([
                    'link_group_id' => $groupId, 'title' => $title, 'url' => $url, 'description' => $description,
                    'is_active' => true, 'sort' => ++$linkSort, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('useful_links');
        Schema::dropIfExists('link_groups');
    }
};
