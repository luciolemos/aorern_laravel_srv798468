<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\GalleryAlbums\Pages\EditGalleryAlbum;
use App\Filament\Resources\GalleryAlbums\RelationManagers\PhotosRelationManager;
use App\Models\GalleryAlbum;
use App\Models\GalleryPhoto;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class GalleryViewerTest extends TestCase
{
    use RefreshDatabase;

    private function album(): GalleryAlbum
    {
        return GalleryAlbum::create(['name' => 'Acervo', 'slug' => 'acervo', 'is_published' => true]);
    }

    public function test_legenda_aceita_ate_mil_caracteres_com_quebra_de_linha(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        Storage::fake('site');
        Storage::disk('site')->put('galeria/a.webp', UploadedFile::fake()->image('a.webp')->getContent());
        $album = $this->album();
        $photo = GalleryPhoto::create(['gallery_album_id' => $album->id, 'image' => 'galeria/a.webp']);
        $component = fn () => Livewire::test(PhotosRelationManager::class, ['ownerRecord' => $album, 'pageClass' => EditGalleryAlbum::class]);

        $caption = "Jogo de vôlei entre o 16º BI Mtz e o NPOR.\nDa esquerda para a direita: ".str_repeat('a', 1000 - 70);
        $caption = mb_substr($caption, 0, 1000);
        $component()->callAction(TestAction::make('edit')->table($photo), data: ['caption' => $caption])->assertHasNoFormErrors();
        $this->assertSame($caption, $photo->fresh()->caption);

        $component()->callAction(TestAction::make('edit')->table($photo), data: ['caption' => str_repeat('b', 1001)])
            ->assertHasFormErrors(['caption' => 'max']);
    }

    public function test_visualizador_tem_contador_ampliar_miniaturas_e_link_por_foto(): void
    {
        $album = $this->album();
        foreach (['Primeira foto', "Segunda\nDa esquerda para a direita: Fulano"] as $i => $caption) {
            GalleryPhoto::create(['gallery_album_id' => $album->id, 'image' => "galeria/$i.webp", 'caption' => $caption, 'sort' => $i]);
        }

        $this->get('/galeria/acervo')->assertOk()
            ->assertSee('id="foto-1"', false)->assertSee('id="foto-2"', false)
            ->assertSee('data-counter', false)->assertSee('data-zoom-toggle', false)
            ->assertSee('data-goto="1"', false)->assertSee('aria-label="Foto 2"', false)
            ->assertSee('Ampliar')
            ->assertSee("Segunda\nDa esquerda para a direita: Fulano", false);
    }
}
