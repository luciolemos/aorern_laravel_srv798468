{{-- Quadro da carteirinha (com aviso de vencimento). Aparece no alto no celular e na lateral no computador. --}}
<div class="card overflow-hidden {{ $class ?? '' }}">
    <div class="bg-olive-800 p-5 text-white">
        <p class="text-xs font-semibold tracking-[0.2em] text-gold-400 uppercase">Carteirinha digital</p>
    </div>
    <div class="p-5">
        @if ($member?->activeCard)
            @if ($cardAlert)
                <p @class([
                    'mb-3 flex gap-2 rounded-lg p-3 text-sm',
                    'bg-red-50 text-red-800 ring-1 ring-red-200' => $cardAlert['tone'] === 'danger',
                    'bg-gold-300/15 text-olive-900 ring-1 ring-gold-500/50' => $cardAlert['tone'] === 'warning',
                ]) role="status">
                    @svg('heroicon-o-exclamation-triangle', 'size-5 shrink-0')
                    <span>{{ $cardAlert['text'] }} <a href="{{ route('contact') }}" class="font-semibold underline">Peça uma nova à secretaria</a>.</span>
                </p>
            @endif
            @include('site.member._card-data', ['card' => $member->activeCard])
            <a href="{{ route('member.card') }}" class="btn-primary mt-4 w-full">Abrir carteirinha</a>
        @elseif ($member?->latestCard)
            @include('site.member._card-data', ['card' => $member->latestCard])
            <p class="mt-3 text-sm text-stone-600">Esta carteirinha não vale mais. <a href="{{ route('contact') }}" class="font-semibold text-olive-700 underline">Fale com a secretaria</a> para emitir uma nova.</p>
        @else
            <p class="text-sm text-stone-600">Sua carteirinha ainda não foi emitida. A secretaria emite após a conferência do cadastro.</p>
        @endif
    </div>
</div>
