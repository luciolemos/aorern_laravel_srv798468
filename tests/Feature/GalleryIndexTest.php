<?php

namespace Tests\Feature;

use App\Models\GalleryAlbum;
use App\Models\GalleryPhoto;
use App\Models\NporClass;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalleryIndexTest extends TestCase
{
    use RefreshDatabase;

    private function album(string $name, array $extra = []): GalleryAlbum
    {
        $album = GalleryAlbum::create(['name' => $name, 'slug' => str($name)->slug(), 'is_published' => true] + $extra);
        GalleryPhoto::create(['gallery_album_id' => $album->id, 'image' => 'galeria/x.webp']);

        return $album;
    }

    public function test_ano_vem_do_campo_da_turma_ou_da_data(): void
    {
        $this->assertSame(1985, $this->album('Turma Humaitá', ['year' => 1985, 'event_date' => '2026-12-18'])->year());

        $linked = $this->album('Formatura antiga', ['event_date' => '2026-12-18']);
        NporClass::create(['year' => '1990', 'gallery_album_id' => $linked->id]);
        $this->assertSame(1990, $linked->fresh()->year());
        $this->assertTrue($linked->fresh()->isClassAlbum());

        // O nome não é mais lido: sem campo nem turma, vale a data do evento.
        $this->assertSame(2026, $this->album('1994 - Turma Dia do Exército', ['event_date' => '2026-12-18'])->year());
        $this->assertNull($this->album('Acervo histórico')->year());
        $this->assertFalse($this->album('Encontro anual')->isClassAlbum());
    }

    public function test_migracao_preenche_o_ano_pela_turma_ou_pelo_nome(): void
    {
        $byName = $this->album('1994 - Turma Dia do Exército', ['event_date' => '2026-12-18']);
        $byClass = $this->album('Turma Olavo Bilac');
        NporClass::create(['year' => '1986', 'gallery_album_id' => $byClass->id]);
        $none = $this->album('Acervo histórico');
        $kept = $this->album('2010 - Turma Sampaio', ['year' => 2011]);

        (require database_path('migrations/2026_12_25_000001_add_year_to_gallery_albums.php'))->fill();

        $this->assertSame(1994, $byName->fresh()->getAttribute('year'));
        $this->assertSame(1986, $byClass->fresh()->getAttribute('year'));
        $this->assertNull($none->fresh()->getAttribute('year'));
        $this->assertSame(2011, $kept->fresh()->getAttribute('year'));
    }

    public function test_galeria_do_ano_mais_recente_ao_mais_antigo_com_busca_e_filtros(): void
    {
        $this->album('Turma Humaitá', ['year' => 1985, 'sort' => 0]);
        $this->album('Turma Heróis da FEB', ['year' => 2024, 'sort' => 5]);
        $this->album('Turma Brigadeiro Sampaio', ['year' => 2010, 'sort' => 1]);
        $this->album('Acervo histórico AORE/RN', ['sort' => 0]);
        $this->album('Solenidade de posse', ['event_date' => '2026-03-10']);

        $this->get(route('gallery.index'))->assertOk()
            ->assertSeeInOrder(['Turmas do NPOR', 'Turma Heróis da FEB', 'Turma Brigadeiro Sampaio', 'Turma Humaitá',
                'Eventos e acervo', 'Solenidade de posse', 'Acervo histórico AORE/RN'])
            ->assertSee('data-link-search', false)
            ->assertSee('<option value="2024">2024</option>', false)
            ->assertSee('data-link-filter="turmas"', false)
            ->assertSee('data-year="1985"', false);

        $this->get(route('gallery.show', GalleryAlbum::where('name', 'Turma Humaitá')->sole()))->assertOk()
            ->assertSee('Turma Humaitá · 1985 · Galeria', false)
            ->assertSee('Galeria · 1985');

        $this->get(route('gallery.show', $this->album('1994 - Turma Dia do Exército', ['year' => 1994])))
            ->assertSee('1994 - Turma Dia do Exército · Galeria', false);
    }

    public function test_ano_no_painel(): void
    {
        $this->actingAs(\App\Models\User::factory()->create(['role' => \App\Enums\UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        $album = $this->album('Turma Humaitá');

        \Livewire\Livewire::test(\App\Filament\Resources\GalleryAlbums\Pages\EditGalleryAlbum::class, ['record' => $album->getRouteKey()])
            ->fillForm(['year' => 1985])->call('save')->assertHasNoFormErrors();
        $this->assertSame(1985, $album->fresh()->getAttribute('year'));

        \Livewire\Livewire::test(\App\Filament\Resources\GalleryAlbums\Pages\EditGalleryAlbum::class, ['record' => $album->getRouteKey()])
            ->fillForm(['year' => 1850])->call('save')->assertHasFormErrors(['year']);
    }
}
