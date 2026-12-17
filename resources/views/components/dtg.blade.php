{{-- Data-hora-grupo (DTG) em fonte mono, ex.: 171430P DEZ 26. Ver App\Support\Dtg. --}}
@props(['at'])
@if ($at)
    <time datetime="{{ $at->toIso8601String() }}" title="Data-hora-grupo: {{ $at->copy()->setTimezone(config('app.timezone'))->translatedFormat('d \d\e F \d\e Y, H\hi') }} (hora de Natal, fuso P)" {{ $attributes->merge(['class' => 'font-mono tracking-[0.12em] uppercase']) }}>{{ \App\Support\Dtg::format($at) }}</time>
@endif
