<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Enums\BoardTermStatus;
use App\Enums\DocumentVisibility;
use App\Enums\FeePaymentMethod;
use App\Enums\MemberStatus;
use App\Models\Document;
use App\Models\Member;
use App\Models\User;
use App\Services\AnnualFeeWorkflow;
use App\Support\FeeReport;
use App\Support\Address;
use App\Support\Phone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Área do associado: dados de contato, troca de senha, carteirinha digital e, para associados
 * ativos, documentos só de associados, aniversariantes do mês, "Minha turma" e o carômetro. Nessas listas só entra quem aceitou aparecer
 * (share_with_members), e do aniversário só se mostra dia e mês, nunca o ano.
 * Dados de cadastro (nome, CPF, NPOR, categoria) só a secretaria altera.
 */
class MemberAreaController extends Controller
{
    /** Início: avisos que pedem ação, resumo (anuidade, carteirinha, turma) e aniversariantes de hoje. */
    public function show(Request $request): View
    {
        [$user, $member, $active] = $this->context($request);

        $birthdays = $active ? $this->birthdaysOfMonth() : collect();

        return view('site.member.home', [
            'user' => $user,
            'member' => $member,
            'active' => $active,
            'cardAlert' => $this->cardAlert($member),
            'birthdaysToday' => $birthdays->filter(fn (Member $m) => $m->isBirthday() && $m->id !== $member?->id)->values(),
            'classmatesCount' => $active ? $this->classmates($member)->count() : 0,
        ]);
    }

    /** Meus dados: identificação, dados pessoais, formação e plano de chamada (editável). */
    public function profile(Request $request): View
    {
        [$user, $member] = $this->context($request, required: true);
        $member->load('boardMemberships.position', 'boardMemberships.term');

        return view('site.member.profile', ['user' => $user, 'member' => $member]);
    }

    public function feePage(Request $request): View
    {
        [, $member, $active] = $this->context($request, required: true);
        abort_unless($active || $member->annualFeePayments->isNotEmpty(), 403, 'A anuidade é dos associados ativos.');

        return view('site.member.fee', ['member' => $member]);
    }

    /**
     * Prestação de contas das anuidades para os associados ativos: só números agregados do ano escolhido
     * (?contas=2027), nunca nomes de quem pagou ou deve, e os documentos da pasta de prestação de contas.
     */
    public function accountsPage(Request $request): View
    {
        [, $member] = $this->context($request, active: true);
        $year = (int) $request->query('contas');

        return view('site.member.accounts', [
            'member' => $member,
            'accounts' => new FeeReport(in_array($year, FeeReport::years(), true) ? $year : FeeReport::defaultYear()),
            'accountsDocuments' => Document::accountability(),
            'documents' => Document::grouped(DocumentVisibility::Members),
        ]);
    }

    public function documents(Request $request): View
    {
        $this->context($request, active: true);

        return view('site.member.documents', ['documents' => Document::grouped(DocumentVisibility::Members)]);
    }

    /** Aniversariantes do mês e "Minha turma", com a autorização para aparecer nas listas. */
    public function classmatesPage(Request $request): View
    {
        [, $member] = $this->context($request, active: true);

        return view('site.member.classmates', [
            'member' => $member,
            'birthdays' => $this->birthdaysOfMonth(),
            'classmates' => $this->classmates($member),
        ]);
    }

    /** Senha e, para quem tem cadastro, as autorizações de aparecer nas listas e mostrar o WhatsApp. */
    public function account(Request $request): View
    {
        [$user, $member] = $this->context($request);

        return view('site.member.account', ['user' => $user, 'member' => $member]);
    }

    /**
     * Usuário, associado (com o que o menu e os avisos usam) e se está ativo. required: precisa de cadastro de
     * associado; active: precisa estar ativo (páginas da associação e "entre associados").
     *
     * @return array{0: User, 1: ?Member, 2: bool}
     */
    private function context(Request $request, bool $required = false, bool $active = false): array
    {
        /** @var User $user */
        $user = $request->user();
        $member = $user->member?->load('activeCard.member', 'latestCard', 'annualFeePayments');
        $isActive = $member?->status === MemberStatus::Ativo;

        abort_if(($required || $active) && ! $member, 404);
        abort_if($active && ! $isActive, 403, 'Só para associados ativos.');

        return [$user, $member, $isActive];
    }

    /**
     * Carômetro: foto, posto e nome de guerra dos associados ativos que aceitaram aparecer aos
     * outros associados e, in memoriam, dos falecidos (Member::scopeOnRoster), por turma do NPOR (a mais recente primeiro) e, dentro da turma, pelo
     * número de aluno. Só para associados ativos, como as outras listas "Entre associados".
     */
    public function roster(Request $request): View
    {
        $member = $request->user()->member;
        abort_unless($member?->status === MemberStatus::Ativo, 403, 'O carômetro é só para associados ativos.');

        $members = Member::query()->onRoster()
            ->with(['boardMemberships' => fn ($q) => $q->whereHas('term', fn ($t) => $t->where('status', BoardTermStatus::Active))->with('position')])
            ->get(['id', 'name', 'war_name', 'rank', 'photo', 'status', 'npor_year', 'military_number', 'branch', 'phone', 'share_with_members', 'share_phone_with_members']);

        $classes = $members
            ->groupBy(fn (Member $m) => (string) ($m->npor_year ?? ''))
            ->map(fn (Collection $group) => $group->sortBy(fn (Member $m) => [(int) $m->military_number ?: PHP_INT_MAX, $m->name])->values())
            ->sortKeysUsing(fn ($a, $b) => ($a === '') <=> ($b === '') ?: strcmp((string) $b, (string) $a));

        return view('site.member.roster', [
            'member' => $member,
            'classes' => $classes,
            'branches' => $members->pluck('branch')->filter()->unique()->sort()->values(),
            'total' => $members->count(),
        ]);
    }

    /** Aniversariantes do mês corrente, em ordem de dia. */
    private function birthdaysOfMonth(): Collection
    {
        return Member::query()->sharedWithMembers()
            ->whereNotNull('birth_date')->whereMonth('birth_date', now()->month)
            ->get(['id', 'name', 'war_name', 'rank', 'photo', 'birth_date', 'npor_year', 'military_number', 'branch', 'phone', 'share_with_members', 'share_phone_with_members'])
            ->sortBy(fn (Member $m) => [$m->birth_date->day, $m->name])->values();
    }

    /** Colegas da mesma turma do NPOR que também são associados, pelo número de aluno. */
    private function classmates(Member $member): Collection
    {
        if (blank($member->npor_year)) {
            return collect();
        }

        return Member::query()->sharedWithMembers()
            ->where('npor_year', $member->npor_year)->whereKeyNot($member->id)
            ->get(['id', 'name', 'war_name', 'rank', 'photo', 'branch', 'military_number', 'phone', 'share_with_members', 'share_phone_with_members'])
            ->sortBy(fn (Member $m) => [(int) $m->military_number ?: PHP_INT_MAX, $m->name])->values();
    }

    /** Aviso de carteirinha suspensa pela anuidade, vencida ou a vencer em até 60 dias. */
    private function cardAlert(?Member $member): ?array
    {
        if ($member?->activeCard && ! $member->isInGoodStanding()) {
            return ['tone' => 'danger', 'text' => 'Sua carteirinha aparece como suspensa na validação até a anuidade em atraso ser paga (Estatuto, Art. 96).'];
        }

        $until = $member?->activeCard?->valid_until?->copy()->endOfDay();
        if (! $until) {
            return null;
        }

        if ($until->isPast()) {
            return ['tone' => 'danger', 'text' => 'Sua carteirinha venceu em '.$until->format('d/m/Y').'.'];
        }

        $days = (int) now()->startOfDay()->diffInDays($until->copy()->startOfDay());

        return $days <= 60
            ? ['tone' => 'warning', 'text' => $days === 0 ? 'Sua carteirinha vence hoje.' : "Sua carteirinha vence em {$days} ".($days === 1 ? 'dia' : 'dias').'.']
            : null;
    }

    /**
     * Liga ou desliga, por consentimento (LGPD), a participação nas listas para associados ou,
     * separadamente, o WhatsApp nessas listas. Sair das listas desliga também o WhatsApp.
     */
    public function privacy(Request $request): RedirectResponse
    {
        $member = $request->user()->member;
        abort_unless($member, 404);

        if ($request->has('share_phone_with_members')) {
            $phone = $request->boolean('share_phone_with_members') && $member->share_with_members;
            $member->update([
                'share_phone_with_members' => $phone,
                'share_phone_with_members_at' => $phone ? now() : null,
            ]);

            return back()->with('status', $phone
                ? 'Pronto: os associados podem chamar você no WhatsApp pelas listas.'
                : 'Pronto: seu WhatsApp não aparece mais nas listas.');
        }

        $share = $request->boolean('share_with_members');
        $member->update([
            'share_with_members' => $share,
            'share_with_members_at' => $share ? now() : null,
        ] + ($share ? [] : ['share_phone_with_members' => false, 'share_phone_with_members_at' => null]));

        return back()->with('status', $share
            ? 'Pronto: você aparece para os outros associados, nas listas e no carômetro.'
            : 'Pronto: você não aparece mais nas listas dos associados nem no carômetro.');
    }

    public function update(Request $request): RedirectResponse
    {
        $member = $request->user()->member;
        abort_unless($member, 404);

        $request->merge(['postal_code' => Address::cepDigits($request->input('postal_code'))]);

        $data = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'postal_code' => ['nullable', 'digits:8'],
            'street' => ['nullable', 'string', 'max:160'],
            'address_number' => ['nullable', 'string', 'max:20'],
            'address_complement' => ['nullable', 'string', 'max:80'],
            'district' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'in:'.implode(',', config('site.states')), 'required_with:city'],
        ], [], ['phone' => 'telefone', 'city' => 'cidade', 'state' => 'UF', 'postal_code' => 'CEP', 'street' => 'logradouro', 'address_number' => 'número', 'address_complement' => 'complemento', 'district' => 'bairro']);

        $member->update(['phone' => Phone::national($data['phone'])] + $data);

        return back()->with('status', 'Contatos e endereço atualizados.');
    }

    public function password(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [], ['current_password' => 'senha atual', 'password' => 'nova senha']);

        $request->user()->update(['password' => $data['password']]);

        return back()->with('status', 'Senha alterada.');
    }

    /**
     * Comprovante de anuidade enviado pelo associado: fica aguardando a conferência da tesouraria, que
     * confirma ou recusa com motivo (o associado recebe e-mail nos dois casos).
     */
    public function fee(Request $request, AnnualFeeWorkflow $workflow): RedirectResponse
    {
        $member = $request->user()->member?->load('annualFeePayments');
        abort_unless($member, 404);
        $years = $member->payableYears();

        $data = $request->validate([
            'year' => ['required', 'integer', 'in:'.implode(',', $years ?: [0])],
            'amount' => ['required', 'numeric', 'min:1', 'max:99999'],
            'paid_on' => ['required', 'date', 'before_or_equal:today', 'after:2000-01-01'],
            'method' => ['required', 'in:'.implode(',', array_keys(FeePaymentMethod::forMembers()))],
            'receipt' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], ['year.in' => 'Escolha um dos anos em aberto.'], ['year' => 'ano', 'amount' => 'valor', 'paid_on' => 'data do pagamento', 'method' => 'forma de pagamento', 'receipt' => 'comprovante', 'notes' => 'observação']);

        $workflow->submit($member, $data, $request->file('receipt'));

        return back()->with('status', 'Comprovante enviado. A tesouraria vai conferir e você recebe a resposta por e-mail.');
    }

    public function card(Request $request): View
    {
        [, $member] = $this->context($request, required: true);

        return view('site.member.card', ['member' => $member, 'card' => $member->activeCard, 'cardAlert' => $this->cardAlert($member)]);
    }
}
