<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\NporClasses\Pages\EditNporClass;
use App\Models\NporClass;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploadsTest extends TestCase
{
    use RefreshDatabase;

    public function test_imagem_trocada_so_e_apagada_depois_que_o_banco_confirma(): void
    {
        Storage::fake('site');
        Storage::disk('site')->put('uploads/turmas/a.txt', 'x');
        Storage::disk('site')->put('uploads/turmas/b.txt', 'y');
        $c = NporClass::create(['year' => '2010', 'photo' => 'uploads/turmas/a.txt']);
        try { DB::transaction(function () use ($c) { $c->update(['photo' => 'uploads/turmas/b.txt']); throw new \RuntimeException('x'); }); } catch (\RuntimeException) {}
        $this->assertSame('uploads/turmas/a.txt', $c->fresh()->photo);
        Storage::disk('site')->assertExists('uploads/turmas/a.txt');
        $c->fresh()->update(['photo' => 'uploads/turmas/b.txt']);
        Storage::disk('site')->assertMissing('uploads/turmas/a.txt');
    }

    public function test_trocar_foto_sem_remover_a_antiga_salva_a_nova(): void
    {
        Storage::fake('site');
        Storage::disk('site')->put('uploads/turmas/old.webp', UploadedFile::fake()->image('a.webp', 50, 50)->getContent());
        $turma = NporClass::create(['year' => '2010', 'photo' => 'uploads/turmas/old.webp']);
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));

        Livewire::test(EditNporClass::class, ['record' => $turma->getRouteKey()])
            ->upload('data.photo.nova', [UploadedFile::fake()->image('nova.png', 80, 60)])
            ->call('save')
            ->assertHasNoFormErrors();

        $photo = $turma->fresh()->photo;
        $this->assertNotSame('uploads/turmas/old.webp', $photo);
        Storage::disk('site')->assertExists($photo);
        Storage::disk('site')->assertMissing('uploads/turmas/old.webp');
    }
}
