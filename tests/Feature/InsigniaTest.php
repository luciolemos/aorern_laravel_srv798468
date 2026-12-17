<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class InsigniaTest extends TestCase
{
    private function render(?string $rank): string
    {
        return Blade::render('<x-insignia :rank="$rank" />', ['rank' => $rank]);
    }

    public function test_numero_de_estrelas_e_estrelas_compostas_por_posto(): void
    {
        // [posto, estrelas no total, compostas (com resplendor), com Cruzeiro do Sul]
        foreach ([['Asp Of', 1, 0, 0], ['2º Ten', 1, 0, 1], ['1º Ten', 2, 0, 2], ['Cap', 3, 0, 3], ['Maj', 3, 1, 3], ['Ten Cel', 3, 2, 3], ['Cel', 3, 3, 3]] as [$rank, $stars, $composed, $blue]) {
            $html = $this->render($rank);
            $this->assertStringContainsString("Insígnia de {$rank}", $html);
            $this->assertSame($stars, substr_count($html, 'scale(1.18)'), $rank);
            $this->assertSame($composed, substr_count($html, 'fill="#d4ad2f"'), $rank);
            $this->assertSame($blue, substr_count($html, 'fill="#1d4f9c"'), $rank);
        }
    }

    public function test_generais_pracas_e_vazio_nao_desenham_nada(): void
    {
        foreach (['Gen Bda', 'Gen Ex', '2º Sgt', 'Sd', 'Al NPOR', null] as $rank) {
            $this->assertStringNotContainsString('<svg', $this->render($rank));
        }
    }
}
