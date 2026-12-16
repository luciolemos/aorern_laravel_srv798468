@props(['seat'])
@php($member = $seat->member)
<figure class="text-center">
    <div class="mx-auto size-28 overflow-hidden rounded-full bg-olive-100 ring-4 ring-white shadow-md">
        @if ($member?->photoUrl())
            <img src="{{ $member->photoUrl() }}" alt="" class="size-full object-cover" loading="lazy">
        @else
            <div class="flex size-full items-center justify-center bg-olive-700 font-display text-3xl text-gold-300">{{ mb_substr($member?->war_name ?: $member?->name ?: '?', 0, 1) }}</div>
        @endif
    </div>
    <figcaption class="mt-3">
        <span class="block text-xs font-semibold tracking-wider text-olive-600 uppercase">{{ $seat->position->name }}</span>
        <span class="mt-0.5 block text-sm font-semibold text-stone-800">{{ $member?->displayName() }}</span>
    </figcaption>
</figure>
