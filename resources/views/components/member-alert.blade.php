{{-- Aviso do painel do associado: tom (danger, warning, info), texto e, se houver, um botão de ação. --}}
@props(['tone' => 'info', 'href' => null, 'action' => null])
<div @class([
    'flex flex-col gap-3 rounded-lg p-4 text-sm sm:flex-row sm:items-center',
    'bg-red-50 text-red-900 ring-1 ring-red-200' => $tone === 'danger',
    'bg-gold-300/15 text-olive-900 ring-1 ring-gold-500/50' => $tone === 'warning',
    'bg-sky-50 text-sky-900 ring-1 ring-sky-200' => $tone === 'info',
]) role="status">
    <span class="flex flex-1 gap-2">
        @svg($tone === 'info' ? 'heroicon-o-information-circle' : 'heroicon-o-exclamation-triangle', 'size-5 shrink-0')
        <span>{{ $slot }}</span>
    </span>
    @if ($href && $action)
        <a href="{{ $href }}" class="btn-outline shrink-0">{{ $action }}</a>
    @endif
</div>
