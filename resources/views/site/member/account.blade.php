{{--
    Senha e privacidade: troca de senha e, para quem tem cadastro ativo, as autorizações (LGPD) de aparecer
    nas listas e no carômetro e de mostrar o WhatsApp. Só o próprio associado liga ou desliga.
--}}
@php($since = $member?->share_with_members_at?->format('d/m/Y'))
<x-layouts.member title="Senha e privacidade" current="account">
    <section class="card p-6 sm:p-8">
        <h2 class="font-display text-xl font-semibold tracking-wide text-olive-900 uppercase">Trocar senha</h2>
        <form method="post" action="{{ route('member.password') }}" class="mt-5 grid gap-5 sm:grid-cols-3">
            @csrf @method('put')
            @foreach (['current_password' => 'Senha atual', 'password' => 'Nova senha', 'password_confirmation' => 'Confirme a nova senha'] as $field => $label)
                <div>
                    <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                    <div class="relative">
                        <input class="form-input pr-11" id="{{ $field }}" name="{{ $field }}" type="password" required autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}">
                        <x-password-toggle :for="$field" />
                    </div>
                    @error($field, 'password')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            @endforeach
            <div class="sm:col-span-3"><button class="btn-outline">Trocar senha</button></div>
        </form>
    </section>

    @if ($member?->status === \App\Enums\MemberStatus::Ativo)
        <section class="card space-y-3 p-6 sm:p-8">
            <h2 class="font-display text-xl font-semibold tracking-wide text-olive-900 uppercase">Entre associados</h2>
            <p class="text-sm text-stone-600">Quem aparece nas listas (aniversariantes, Minha turma) e no carômetro, só para associados logados, e na lista de aniversariantes do mês que a secretaria divulga entre os associados. Nada disso fica público no site.</p>
    <form method="post" action="{{ route('member.privacy') }}" @class([
        'rounded-lg p-4 text-sm sm:flex sm:items-center sm:gap-4',
        'border border-gold-500/60 bg-gold-300/15' => ! $member->share_with_members,
        'border border-stone-200 bg-stone-50' => $member->share_with_members,
    ])>
        @csrf @method('put')
        @if ($member->share_with_members)
            <input type="hidden" name="share_with_members" value="0">
            <p class="flex-1 text-stone-600">Você aparece para os outros associados, nestas listas e no carômetro{{ $since ? ', desde '.$since : '' }}: foto, posto e nome de guerra, arma, ano do NPOR e número de aluno e o dia e mês do aniversário (nunca o ano). Você também entra na lista de aniversariantes do mês que a secretaria afixa no mural da sede e envia aos grupos de WhatsApp da associação (dia e mês, posto e nome de guerra, nome e turma).</p>
            <button class="btn-outline mt-3 shrink-0 sm:mt-0">Deixar de aparecer</button>
        @else
            <input type="hidden" name="share_with_members" value="1">
            <p class="flex-1 text-stone-700"><strong>Você não aparece nestas listas nem no carômetro.</strong> Ao ativar, os outros associados logados veem sua foto, posto e nome de guerra, arma, ano do NPOR e número de aluno e o dia e mês do seu aniversário (nunca o ano), e você entra na lista de aniversariantes do mês que a secretaria afixa no mural da sede e envia aos grupos de WhatsApp da associação (dia e mês, posto e nome de guerra, nome e turma). Nada disso fica público no site, e você pode desligar quando quiser.</p>
            <button class="btn-primary mt-3 shrink-0 sm:mt-0">Aparecer para os associados</button>
        @endif
    </form>
    @if ($member->share_with_members)
        <form method="post" action="{{ route('member.privacy') }}" class="mt-3 rounded-lg border border-stone-200 bg-stone-50 p-4 text-sm sm:flex sm:items-center sm:gap-4">
            @csrf @method('put')
            @if ($member->share_phone_with_members)
                <input type="hidden" name="share_phone_with_members" value="0">
                <p class="flex-1 text-stone-600">@svg('rede-whatsapp', 'mr-1 inline size-4 align-[-2px] text-[#1f9d55]') Seu WhatsApp aparece nas listas{{ $member->share_phone_with_members_at ? ' desde '.$member->share_phone_with_members_at->format('d/m/Y') : '' }}: os associados podem chamar você ou dar os parabéns no aniversário.</p>
                <button class="btn-outline mt-3 shrink-0 sm:mt-0">Ocultar meu WhatsApp</button>
            @else
                <input type="hidden" name="share_phone_with_members" value="1">
                <p class="flex-1 text-stone-700">@svg('rede-whatsapp', 'mr-1 inline size-4 align-[-2px] text-[#1f9d55]') <strong>Seu WhatsApp não aparece.</strong> Ao mostrar, os associados logados veem um botão para chamar você no WhatsApp (e, por ele, ficam sabendo o número do seu celular).@if (blank($member->phone)) Cadastre o celular em <a href="{{ route('member.profile') }}" class="underline">Meus dados</a>.@endif</p>
                <button class="btn-primary mt-3 shrink-0 sm:mt-0">Mostrar meu WhatsApp</button>
            @endif
        </form>
    @endif
        </section>
    @endif
</x-layouts.member>
