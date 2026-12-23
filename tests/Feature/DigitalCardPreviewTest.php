<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Filament\Resources\Members\RelationManagers\DigitalCardsRelationManager;
use App\Models\DigitalCard;
use App\Models\Member;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class DigitalCardPreviewTest extends TestCase
{
    use RefreshDatabase;

    private function member(): Member
    {
        Storage::fake('site');
        $member = Member::create(['registration' => '2010-10', 'name' => 'Ana Souza', 'cpf' => '52998224725', 'category' => 'efetivo', 'status' => 'ativo']);
        $this->putPhoto('uploads/associados/ana.jpg');
        Member::whereKey($member->id)->update(['photo' => 'uploads/associados/ana.jpg']);

        return $member->refresh();
    }

    private function putPhoto(string $path): void
    {
        Storage::disk('site')->put($path, UploadedFile::fake()->image('foto.jpg', 60, 60)->getContent());
    }

    private function staff(): User
    {
        return User::factory()->create(['role' => UserRole::Gerente, 'app_authentication_secret' => 'JBSWY3DPEHPK3PXP']);
    }

    public function test_emissao_guarda_copia_da_foto_que_sobrevive_a_troca_na_ficha(): void
    {
        $member = $this->member();
        $card = DigitalCard::issueFor($member);

        $copy = $card->snapshot['photo'];
        $this->assertStringStartsWith(DigitalCard::PHOTO_FOLDER.'/', $copy);
        $this->assertSame('uploads/associados/ana.jpg', $card->snapshot['photo_source']);
        Storage::disk('site')->assertExists($copy);

        // Troca a foto na ficha: o arquivo antigo é apagado, a cópia da carteirinha fica.
        $this->putPhoto('uploads/associados/ana-nova.jpg');
        $member->update(['photo' => 'uploads/associados/ana-nova.jpg']);

        Storage::disk('site')->assertMissing('uploads/associados/ana.jpg');
        Storage::disk('site')->assertExists($copy);
        $card->refresh();
        $this->assertFalse($card->photoMissing());
        $this->assertTrue($card->photoChanged());
    }

    public function test_carteirinha_antiga_sem_copia_aparece_como_foto_ausente(): void
    {
        $member = $this->member();
        $card = DigitalCard::issueFor($member);
        $card->update(['snapshot' => ['photo' => 'uploads/associados/apagada.jpg'] + $card->snapshot]);

        $this->assertTrue($card->refresh()->photoMissing());
    }

    public function test_excluir_associado_apaga_as_copias_das_fotos(): void
    {
        $member = $this->member();
        $copy = DigitalCard::issueFor($member)->snapshot['photo'];

        $member->delete();

        Storage::disk('site')->assertMissing($copy);
        $this->assertSame(0, DigitalCard::count());
    }

    public function test_previas_so_para_a_equipe(): void
    {
        $member = $this->member();
        $card = DigitalCard::issueFor($member);

        $this->get(route('panel.card-preview', $card))->assertRedirect();

        $associado = User::factory()->create(['role' => UserRole::Associado]);
        $this->actingAs($associado)->get(route('panel.card-preview', $card))->assertForbidden();
        $this->actingAs($associado)->get(route('panel.card-draft', $member))->assertForbidden();
    }

    public function test_equipe_ve_a_carteirinha_emitida_e_a_previa(): void
    {
        $member = $this->member();
        $card = DigitalCard::issueFor($member);
        $this->actingAs($this->staff());

        $this->get(route('panel.card-preview', $card))->assertOk()
            ->assertSee('ANA SOUZA')->assertSee($card->code)->assertSee(Storage::disk('site')->url($card->snapshot['photo']))
            ->assertSee('<svg', false)->assertDontSee('na emissão');

        $this->get(route('panel.card-draft', [$member, 'validade' => '2030-12-31']))->assertOk()
            ->assertSee('000002-AORE/RN')->assertSee('12/30')->assertSee('QR code')
            ->assertSee(Storage::disk('site')->url('uploads/associados/ana.jpg'));

        // Sem data informada, a validade padrão da emissão: fim do ano, daqui a dois anos.
        $this->get(route('panel.card-draft', $member))->assertOk()->assertSee(now()->addYears(2)->format('12/y'));
    }

    public function test_acao_ver_carteirinha_avisa_quando_a_foto_mudou(): void
    {
        $member = $this->member();
        $card = DigitalCard::issueFor($member);
        $this->putPhoto('uploads/associados/ana-nova.jpg');
        $member->update(['photo' => 'uploads/associados/ana-nova.jpg']);
        $this->actingAs($this->staff());

        Livewire::test(DigitalCardsRelationManager::class, ['ownerRecord' => $member, 'pageClass' => EditMember::class])
            ->assertActionVisible(TestAction::make('card')->table($card))
            ->mountAction(TestAction::make('card')->table($card))
            ->assertMountedActionModalSee('A foto da ficha mudou depois da emissão')
            ->assertMountedActionModalSeeHtml(route('panel.card-preview', $card));
    }

    public function test_modal_de_emissao_mostra_a_previa(): void
    {
        $member = $this->member();
        $this->actingAs($this->staff());

        Livewire::test(DigitalCardsRelationManager::class, ['ownerRecord' => $member, 'pageClass' => EditMember::class])
            ->mountAction(TestAction::make('issue')->table())
            ->assertMountedActionModalSeeHtml(route('panel.card-draft', $member));
    }
}
