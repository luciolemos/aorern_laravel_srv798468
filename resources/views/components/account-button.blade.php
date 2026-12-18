{{--
    Botão do usuário logado no cabeçalho: "Painel" para a equipe e "Minha área" para o associado,
    com a foto dele no lugar do ícone (sem foto cadastrada, fica o ícone).
--}}
@php
    $user = auth()->user();
    $panel = $user->role?->canAccessPanel();
    $photo = $panel ? null : $user->member?->photoUrl();
@endphp
<a href="{{ $panel ? url('/painel') : route('member.area') }}" {{ $attributes->class('btn-gold') }}>
    @if ($photo)
        <img src="{{ $photo }}" alt="" class="-my-1 size-6 shrink-0 rounded-full object-cover ring-2 ring-olive-950/40" width="24" height="24">
    @else
        @svg($panel ? 'heroicon-o-squares-2x2' : 'heroicon-o-user-circle', 'size-5')
    @endif
    {{ $panel ? 'Painel' : 'Minha área' }}
</a>
