<?php

namespace Database\Seeders;

use App\Models\BoardPosition;
use App\Models\PostCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Dados de referência para um banco novo: cargos da diretoria e categorias de notícia.
 * Não cria usuários nem associados (o primeiro admin: php artisan make:filament-user).
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            'Diretoria executiva' => ['Presidente', 'Vice-Presidente', '1º Secretário', '2º Secretário', '1º Tesoureiro', '2º Tesoureiro', 'Diretor de Comunicação Social', 'Diretor Social'],
            'Conselho fiscal' => ['Presidente do Conselho Fiscal', 'Conselheiro Fiscal', 'Conselheiro Fiscal Suplente'],
        ];

        $sort = 0;
        foreach ($positions as $group => $names) {
            foreach ($names as $name) {
                BoardPosition::firstOrCreate(['name' => $name], ['group' => $group, 'sort' => ++$sort]);
            }
        }

        foreach (['Solenidades' => '#556b2f', 'Encontros de turma' => '#b5841c', 'Comunicados' => '#1f4e8c', 'Memória' => '#7c2d12'] as $name => $color) {
            PostCategory::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'color' => $color]);
        }
    }
}
