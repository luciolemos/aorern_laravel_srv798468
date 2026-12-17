{{-- Ícone de mira (retículo): círculo, quatro hastes cruzando a borda e ponto central. Herda a cor do texto.
     :ponto="false" tira o ponto central (ex.: quando há texto no meio, como na página 404). --}}
@props(['ponto' => true])
<svg {{ $attributes->merge(['class' => 'size-5', 'stroke-width' => '1.8']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="square" aria-hidden="true">
    <circle cx="12" cy="12" r="7.5"/>
    <path d="M12 1.5v6M12 16.5v6M1.5 12h6M16.5 12h6"/>
    @if ($ponto)
        <circle cx="12" cy="12" r="1.2" fill="currentColor" stroke="none"/>
    @endif
</svg>
