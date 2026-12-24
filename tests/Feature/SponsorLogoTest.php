<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\Sponsors\Pages\ManageSponsors;
use App\Models\Sponsor;
use App\Models\User;
use App\Support\SponsorLogo;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SponsorLogoTest extends TestCase
{
    use RefreshDatabase;

    /** PNG com fundo (cor ou transparente) e um retângulo azul fora do centro. */
    private function png(?array $background, int $w = 400, int $h = 200): string
    {
        $image = imagecreatetruecolor($w, $h);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        $fill = $background === null
            ? imagecolorallocatealpha($image, 0, 0, 0, 127)
            : imagecolorallocate($image, ...$background);
        imagefill($image, 0, 0, $fill);
        imagefilledrectangle($image, 20, 30, 120, 80, imagecolorallocate($image, 30, 60, 200));
        ob_start();
        imagepng($image);

        return (string) ob_get_clean();
    }

    /** @return array{0:int,1:int,2:int,3:int} */
    private function pixel(string $path, int $x, int $y): array
    {
        $image = imagecreatefromstring(Storage::disk('site')->get($path));
        $c = imagecolorat($image, $x, $y);

        return [($c >> 16) & 0xFF, ($c >> 8) & 0xFF, $c & 0xFF, ($c >> 24) & 0x7F];
    }

    public function test_fundo_solido_vira_transparente_e_a_logo_vai_para_a_moldura_centralizada(): void
    {
        Storage::fake('site')->put('uploads/patrocinadores/logo.png', $this->png([232, 232, 232]));

        $path = SponsorLogo::normalize('uploads/patrocinadores/logo.png');

        $this->assertStringEndsWith('.webp', $path);
        Storage::disk('site')->assertMissing('uploads/patrocinadores/logo.png');
        [$w, $h] = getimagesizefromstring(Storage::disk('site')->get($path));
        $this->assertSame([SponsorLogo::WIDTH, SponsorLogo::HEIGHT], [$w, $h]);

        // Canto transparente (o cinza saiu) e o retângulo azul no centro da moldura.
        $this->assertSame(127, $this->pixel($path, 2, 2)[3]);
        $center = $this->pixel($path, 300, 150);
        $this->assertLessThan(10, $center[3]);
        $this->assertGreaterThan(150, $center[2]);
    }

    public function test_fundo_preso_dentro_das_letras_sai_so_em_area_pequena(): void
    {
        // Fundo cinza; um anel azul com miolo cinza pequeno e um quadro azul com miolo cinza grande (> 3%).
        $image = imagecreatetruecolor(400, 200);
        $gray = imagecolorallocate($image, 232, 232, 232);
        $blue = imagecolorallocate($image, 30, 60, 200);
        imagefill($image, 0, 0, $gray);
        imagefilledrectangle($image, 20, 60, 80, 120, $blue);
        imagefilledrectangle($image, 40, 80, 60, 100, $gray);
        imagefilledrectangle($image, 200, 20, 380, 180, $blue);
        imagefilledrectangle($image, 220, 40, 360, 160, $gray);
        ob_start();
        imagepng($image);
        Storage::fake('site')->put('uploads/patrocinadores/miolo.png', (string) ob_get_clean());

        $path = SponsorLogo::normalize('uploads/patrocinadores/miolo.png');

        // O recorte vai de x=20 a 380 e y=20 a 180 (360 × 160), centralizado na moldura.
        $map = function (int $x, int $y) use ($path): array {
            [$w, $h] = getimagesizefromstring(Storage::disk('site')->get($path));
            $scale = min(540 / 360, 230 / 160, sqrt(62000 / (360 / 160)) / 160);
            $ox = intdiv($w - (int) round(360 * $scale), 2);
            $oy = intdiv($h - (int) round(160 * $scale), 2);

            return $this->pixel($path, $ox + (int) (($x - 20) * $scale), $oy + (int) (($y - 20) * $scale));
        };
        $this->assertSame(127, $map(50, 90)[3], 'Miolo pequeno: transparente.');
        $this->assertLessThan(10, $map(290, 100)[3], 'Miolo grande: fica, pode ser parte do desenho.');
        $this->assertLessThan(10, $map(30, 70)[3], 'O desenho azul fica.');
    }

    public function test_logo_transparente_e_so_recortada_e_centralizada(): void
    {
        Storage::fake('site')->put('uploads/patrocinadores/logo.png', $this->png(null));

        $path = SponsorLogo::normalize('uploads/patrocinadores/logo.png');

        $this->assertSame(127, $this->pixel($path, 2, 2)[3]);
        $this->assertLessThan(10, $this->pixel($path, 300, 150)[3]);
    }

    public function test_fundo_que_nao_e_solido_fica(): void
    {
        // Cantos de cores diferentes (como foto ou degradê): nada é apagado.
        $image = imagecreatetruecolor(200, 100);
        imagefilledrectangle($image, 0, 0, 99, 99, imagecolorallocate($image, 250, 250, 250));
        imagefilledrectangle($image, 100, 0, 199, 99, imagecolorallocate($image, 20, 20, 20));
        ob_start();
        imagepng($image);
        Storage::fake('site')->put('uploads/patrocinadores/foto.png', (string) ob_get_clean());

        $path = SponsorLogo::normalize('uploads/patrocinadores/foto.png');

        $this->assertLessThan(10, $this->pixel($path, 300, 150)[3]);
        $this->assertSame(127, $this->pixel($path, 2, 2)[3], 'A sobra da moldura é transparente.');
        $this->assertLessThan(10, $this->pixel($path, 150, 150)[3], 'O fundo claro da imagem fica.');
    }

    public function test_arquivo_que_nao_e_imagem_fica_como_esta(): void
    {
        Storage::fake('site')->put('uploads/patrocinadores/x.png', 'não é imagem');

        $this->assertSame('uploads/patrocinadores/x.png', SponsorLogo::normalize('uploads/patrocinadores/x.png'));
    }

    public function test_salvar_patrocinador_nivela_a_logo(): void
    {
        Storage::fake('site')->put('uploads/patrocinadores/logo.png', $this->png([255, 255, 255]));

        $sponsor = Sponsor::create(['name' => 'Padaria Exemplo', 'logo' => 'uploads/patrocinadores/logo.png']);

        $this->assertStringEndsWith('.webp', $sponsor->logo);
        Storage::disk('site')->assertExists($sponsor->logo);
    }

    public function test_painel_guarda_o_fundo_escuro_e_o_site_mostra_o_cartao_oliva(): void
    {
        Storage::fake('site')->put('uploads/patrocinadores/logo.png', $this->png(null));
        config(['site.show_sponsors' => true]);
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']));
        $sponsor = Sponsor::create(['name' => 'Ótica Exemplo', 'logo' => 'uploads/patrocinadores/logo.png']);
        $this->assertFalse($sponsor->logo_dark);

        Livewire::test(ManageSponsors::class)
            ->mountAction(TestAction::make('edit')->table($sponsor))
            ->setActionData(['logo_dark' => true])
            ->callMountedAction()
            ->assertHasNoActionErrors();

        $this->assertTrue($sponsor->fresh()->logo_dark);
        auth()->logout();
        $this->get('/')->assertOk()->assertSee('bg-olive-950!', false);
    }

    public function test_comando_nivela_as_logos_e_guarda_o_original(): void
    {
        Storage::fake('site')->put('uploads/patrocinadores/antiga.png', $this->png([240, 240, 240]));
        $sponsor = Sponsor::create(['name' => 'Padaria Exemplo', 'logo' => 'uploads/patrocinadores/antiga.webp']);
        // Simula uma logo cadastrada antes do tratamento automático.
        Sponsor::whereKey($sponsor->id)->update(['logo' => 'uploads/patrocinadores/antiga.png']);

        $this->artisan('patrocinadores:nivelar-logos')->assertSuccessful();

        $logo = $sponsor->fresh()->logo;
        $this->assertStringEndsWith('.webp', $logo);
        Storage::disk('site')->assertExists($logo);
        Storage::disk('site')->assertExists('uploads/patrocinadores/antiga.png');
        $this->assertSame(127, $this->pixel($logo, 2, 2)[3]);
    }
}
