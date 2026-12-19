@props(['seat'])
@php($member = $seat->member)
<figure class="text-center">
    <div class="relative mx-auto size-28">
        <div class="size-28 overflow-hidden rounded-full bg-olive-100 shadow-md ring-4 ring-white">
            @if ($member?->photoUrl())
                <img src="{{ $member->photoUrl() }}" alt="" class="size-full object-cover" loading="lazy">
            @else
                <div class="flex size-full items-center justify-center bg-olive-700 font-display text-3xl text-gold-300">{{ mb_substr($member?->war_name ?: $member?->name ?: '?', 0, 1) }}</div>
            @endif
        </div>
        {{-- Platina do posto, presa ao lado da foto (só oficiais do Aspirante ao Coronel). --}}
        <x-insignia :rank="$member?->rank" class="absolute -right-3 -bottom-1 h-16 drop-shadow-[0_2px_3px_rgb(20_24_12/0.35)]" />
    </div>
    <figcaption class="mt-3">
        <span class="block text-xs font-semibold tracking-wider text-olive-600 uppercase">{{ $seat->position->name }}</span>
        <span class="mt-0.5 block text-sm font-semibold text-stone-800">{{ $member?->displayName() }}</span>
    </figcaption>
</figure>
