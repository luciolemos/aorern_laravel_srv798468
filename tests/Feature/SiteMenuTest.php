<?php

namespace Tests\Feature;

use App\Support\InstitutionalMenu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Menu do topo: Diretoria dentro de Institucional > AORE/RN; Turmas no topo e em Institucional > NPOR. */
class SiteMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_diretoria_no_institucional_e_turmas_nos_dois(): void
    {
        $this->get(route('home'));
        $groups = InstitutionalMenu::groups();
        $this->assertContains(route('board'), array_column($groups['AORE/RN'], 'url'));
        $this->assertSame('Diretoria', $groups['AORE/RN'][3]['label']);
        $this->assertContains(route('npor-classes'), array_column($groups['NPOR'], 'url'));

        $html = $this->get(route('home'))->assertOk()->getContent();
        $nav = str($html)->betweenFirst('aria-label="Principal">', '</nav>');
        $this->assertStringNotContainsString('>Diretoria<', $nav);
        $this->assertStringContainsString('>Turmas<', $nav);

        // Na Diretoria, o item "Institucional" do topo fica aceso.
        $board = $this->get(route('board'))->assertOk()->getContent();
        $button = str($board)->betweenFirst('aria-label="Principal">', 'data-toggle="menu-institucional"')->afterLast('<button');
        $this->assertStringContainsString('text-gold-300', $button);
    }
}
