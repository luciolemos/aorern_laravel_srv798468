<?php

namespace Tests\Feature;

use App\Enums\BoardTermStatus;
use App\Enums\UserRole;
use App\Models\BoardPosition;
use App\Models\BoardTerm;
use App\Models\DigitalCard;
use App\Models\Member;
use App\Models\NporClass;
use App\Models\Post;
use App\Models\User;
use App\Services\SiteAssistant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use RuntimeException;
use Tests\TestCase;

class SiteAssistantTest extends TestCase
{
    use RefreshDatabase;

    private function enableAssistant(): MockInterface
    {
        return $this->mock(SiteAssistant::class, function (MockInterface $assistant): void {
            $assistant->shouldReceive('isEnabled')->andReturn(true);
        });
    }

    public function test_assistente_fica_escondido_sem_a_chave_da_api(): void
    {
        $this->get('/')->assertOk()->assertDontSee('data-assistant', false);
        $this->get('/privacidade')->assertOk()->assertDontSee('Anthropic');

        $this->postJson(route('assistant.ask'), ['question' => 'Olá'])->assertNotFound();
        $this->getJson(route('assistant.history'))->assertNotFound();
    }

    public function test_assistente_aparece_nas_paginas_publicas_e_na_politica_de_privacidade(): void
    {
        $this->enableAssistant();

        foreach (['/', '/sobre', '/diretoria', '/turmas', '/noticias', '/institucional', '/contato', '/filiacao'] as $page) {
            $this->get($page)->assertOk()
                ->assertSee('data-assistant-open', false)
                ->assertSee('Dúvidas? Fale com o Guardião');
        }

        $this->get('/privacidade')->assertOk()
            ->assertSee('id="assistente"', false)
            ->assertSee('Anthropic')
            ->assertSee('inteligência artificial');
    }

    public function test_assistente_fica_fora_da_entrada_e_da_area_do_associado(): void
    {
        $this->enableAssistant();

        $this->get(route('login'))->assertOk()->assertDontSee('data-assistant-open', false);

        $user = User::factory()->create(['role' => UserRole::Associado]);
        $member = Member::create(['user_id' => $user->id, 'registration' => 'R1', 'name' => 'Associado Teste', 'cpf' => '00000000001', 'status' => 'ativo', 'category' => 'efetivo', 'npor_year' => '2010']);
        DigitalCard::issueFor($member, now()->addYear());

        foreach (['member.area', 'member.roster', 'member.card'] as $route) {
            $this->actingAs($user)->get(route($route))->assertOk()->assertDontSee('data-assistant-open', false);
        }
    }

    public function test_conversa_fica_so_na_visita(): void
    {
        $assistant = $this->enableAssistant();
        $assistant->shouldReceive('answer')->once()
            ->with([['role' => 'user', 'content' => 'Quem pode se filiar?']])
            ->andReturn('Os formados no NPOR do 16º BI Mtz.');
        $assistant->shouldReceive('answer')->once()
            ->with([
                ['role' => 'user', 'content' => 'Quem pode se filiar?'],
                ['role' => 'assistant', 'content' => 'Os formados no NPOR do 16º BI Mtz.'],
                ['role' => 'user', 'content' => 'Como faço?'],
            ])
            ->andReturn('Pelo formulário de filiação.');
        $assistant->shouldReceive('answer')->once()
            ->with([['role' => 'user', 'content' => 'Recomeçando']])
            ->andReturn('Claro.');

        $this->postJson(route('assistant.ask'), ['question' => '  Quem pode se filiar? ', 'reset' => true])
            ->assertOk()->assertExactJson(['answer' => 'Os formados no NPOR do 16º BI Mtz.']);
        $this->postJson(route('assistant.ask'), ['question' => 'Como faço?'])
            ->assertOk()->assertExactJson(['answer' => 'Pelo formulário de filiação.']);
        $this->getJson(route('assistant.history'))->assertOk()->assertExactJson(['messages' => [
            ['role' => 'user', 'content' => 'Quem pode se filiar?'],
            ['role' => 'assistant', 'content' => 'Os formados no NPOR do 16º BI Mtz.'],
            ['role' => 'user', 'content' => 'Como faço?'],
            ['role' => 'assistant', 'content' => 'Pelo formulário de filiação.'],
        ]]);

        $this->postJson(route('assistant.ask'), ['question' => 'Recomeçando', 'reset' => true])
            ->assertOk()->assertExactJson(['answer' => 'Claro.']);
    }

    public function test_pergunta_precisa_ser_preenchida_e_curta(): void
    {
        $this->enableAssistant()->shouldNotReceive('answer');

        $this->postJson(route('assistant.ask'), ['question' => ''])
            ->assertUnprocessable()->assertJsonValidationErrors(['question' => 'Escreva a sua pergunta.']);
        $this->postJson(route('assistant.ask'), ['question' => str_repeat('a', 501)])
            ->assertUnprocessable()->assertJsonValidationErrors(['question' => 'no máximo 500 caracteres']);
    }

    public function test_falha_da_api_devolve_mensagem_amigavel(): void
    {
        $this->enableAssistant()->shouldReceive('answer')->andThrow(new RuntimeException('timeout'));

        $this->postJson(route('assistant.ask'), ['question' => 'Olá'])
            ->assertServiceUnavailable()
            ->assertExactJson(['answer' => SiteAssistant::UNAVAILABLE_ANSWER]);
    }

    public function test_visitante_tem_limite_de_perguntas_por_minuto(): void
    {
        $this->enableAssistant()->shouldReceive('answer')->times(6)->andReturn('Resposta.');

        foreach (range(1, 6) as $attempt) {
            $this->postJson(route('assistant.ask'), ['question' => "Pergunta {$attempt}"])->assertOk();
        }

        $this->postJson(route('assistant.ask'), ['question' => 'Mais uma'])
            ->assertTooManyRequests()
            ->assertJsonPath('answer', 'Você enviou muitas perguntas seguidas. Aguarde um minuto e tente de novo.');
    }

    public function test_instrucoes_trazem_o_conteudo_publicado_e_as_regras(): void
    {
        $term = BoardTerm::create(['name' => 'Diretoria 2025–2027', 'status' => BoardTermStatus::Active, 'starts_on' => '2025-01-01']);
        $member = Member::create(['registration' => '2010-10', 'name' => 'ANA SOUZA', 'cpf' => '52998224725', 'status' => 'ativo', 'rank' => '2º Ten', 'war_name' => 'SOUZA']);
        $term->memberships()->create(['board_position_id' => BoardPosition::create(['name' => 'Presidente'])->id, 'member_id' => $member->id]);

        NporClass::create(['year' => '1998', 'name' => 'Turma Tiradentes', 'is_published' => true]);
        NporClass::create(['year' => '1999', 'name' => 'Turma escondida', 'is_published' => false]);
        Post::create(['title' => 'Formatura da turma', 'slug' => 'formatura', 'body' => '<p>Texto.</p>', 'status' => 'published']);
        Post::create(['title' => 'Rascunho', 'slug' => 'rascunho', 'body' => '<p>Texto.</p>']);

        $instructions = (new SiteAssistant)->instructions();

        $this->assertStringContainsString('Você é o Guardião', $instructions);
        $this->assertStringContainsString('Não opine sobre política partidária', $instructions);
        $this->assertStringContainsString(config('site.contact.phone_display'), $instructions);
        $this->assertStringContainsString('exclusivo para oficiais e ex-alunos formados pelo NPOR', $instructions);
        $this->assertStringContainsString(route('membership.status'), $instructions);
        $this->assertStringContainsString('### Missão Institucional', $instructions);
        $this->assertStringContainsString('Fundação: 10 de dezembro de 1993', $instructions);
        $this->assertStringContainsString('filiada ao Conselho Nacional de Oficiais da Reserva (CNOR)', $instructions);
        $this->assertStringContainsString('22 de abril de 1997', $instructions, 'A página do CNOR entra no conhecimento do Guardião.');
        $this->assertStringContainsString('- Exército e Defesa · Exército Brasileiro', $instructions, 'Links úteis do cadastro entram.');
        $this->assertStringNotContainsString('Selo Institucional', $instructions, 'Página escondida não entra.');
        $this->assertStringContainsString('- Presidente: 2º Ten SOUZA', $instructions);
        $this->assertStringNotContainsString('52998224725', $instructions);
        $this->assertStringContainsString('Turma 1998 (Turma Tiradentes)', $instructions);
        $this->assertStringNotContainsString('Turma escondida', $instructions);
        $this->assertStringContainsString('- Formatura da turma (', $instructions);
        $this->assertStringNotContainsString('Rascunho', $instructions);
        $this->assertSame($instructions, (new SiteAssistant)->instructions(), 'As instruções precisam ser idênticas a cada pedido para o cache funcionar.');
    }

    public function test_guardiao_conhece_o_estatuto_publicado(): void
    {
        $sem = (new SiteAssistant)->instructions();
        $this->assertStringContainsString('O texto do Estatuto ainda não está publicado', $sem, 'O rascunho da migração não entra.');
        $this->assertStringNotContainsString('Art. 96', $sem);

        \App\Models\StatuteVersion::query()->sole()->update(['published_at' => now()]);
        config(['site.annual_fee.minimum_wage' => '1627']);
        $instructions = (new SiteAssistant)->instructions();

        $this->assertStringContainsString('## Estatuto Social', $instructions);
        $this->assertStringContainsString('### CAPÍTULO IV — Dos Associados', $instructions);
        $this->assertStringContainsString('Art. 96 – Da identificação dos associados', $instructions);
        $this->assertStringNotContainsString('**Art.', $instructions, 'Sem marcação de negrito.');
        $this->assertStringContainsString(route('institutional.statute').'#art-11', $instructions);
        $this->assertStringContainsString('R$ 162 (1/10 do salário mínimo)', $instructions);
        $this->assertStringContainsString('11. Estatuto Social', $instructions);
    }

    public function test_saudacao_cita_o_estatuto_e_traz_sugestoes(): void
    {
        $this->enableAssistant();
        $this->get(route('home'))->assertOk()
            ->assertSee('data-assistant-suggestion', false)
            ->assertSee('Como me filiar?')
            ->assertDontSee('Quem pode votar?');

        \App\Models\StatuteVersion::query()->sole()->update(['published_at' => now()]);
        $this->get(route('home'))->assertOk()
            ->assertSee('indicando o artigo')
            ->assertSee('Quem pode votar?')
            ->assertSee('Como funciona a anuidade?');
    }
}
