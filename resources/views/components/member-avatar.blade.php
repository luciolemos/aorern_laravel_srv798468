@props(['member'])
{{-- Foto pequena e redonda do associado; sem foto, o ícone de pessoa. --}}
<span class="flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-full bg-olive-100 text-olive-700 ring-1 ring-stone-200">
    @if ($member->photoUrl())
        <img src="{{ $member->photoUrl() }}" alt="" class="size-full object-cover" loading="lazy" width="40" height="40">
    @else
        @svg('heroicon-o-user', 'size-5')
    @endif
</span>
