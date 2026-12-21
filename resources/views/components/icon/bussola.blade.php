{{-- Ícone de bússola: círculo, marcas dos quatro pontos cardeais e agulha em losango (norte cheio,
     sul vazado). Mesmo traço da mira (x-icon.mira). Herda a cor do texto. --}}
<svg {{ $attributes->merge(['class' => 'size-5', 'stroke-width' => '1.8']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="square" stroke-linejoin="miter" aria-hidden="true">
    <circle cx="12" cy="12" r="9.5"/>
    <path d="M12 2.5v2M12 19.5v2M2.5 12h2M19.5 12h2"/>
    <path d="M15.2 8.8 13.1 13.1 8.8 15.2 10.9 10.9Z"/>
    <path d="M15.2 8.8 10.9 10.9 13.1 13.1Z" fill="currentColor" stroke="none"/>
</svg>
