{{--
    Marca horizontal completa da AORE/RN, em HTML (texto real, nítido em qualquer tamanho):
    ícone "A" com cantoneiras + AORE/RN + nome por extenso + RIO GRANDE DO NORTE.
    Mesmo desenho de public/images/brand/kit/02-horizontal/aorern-horizontal-completo-negativo.svg.
    size: "sm" (cabeçalho) ou "lg" (rodapé, menu do celular).
--}}
@props(['size' => 'sm'])
@php
    $lg = $size === 'lg';
@endphp
<span {{ $attributes->class(['inline-flex items-center', 'gap-2.5' => ! $lg, 'gap-4' => $lg]) }}>
    <img src="{{ asset('images/brand/aorern-icone.svg') }}" alt="" @class(['shrink-0', 'size-11' => ! $lg, 'size-16' => $lg])>
    <span class="flex min-w-0 flex-col">
        <span @class(['font-stencil leading-none tracking-wider text-white', 'text-[1.45rem]' => ! $lg, 'text-[2.3rem]' => $lg])>AORE/RN</span>
        <span @class(['font-display leading-none font-semibold whitespace-nowrap text-sand-300 uppercase', 'mt-1 text-[0.56rem] tracking-[0.04em]' => ! $lg, 'mt-2 text-[0.8rem] tracking-[0.05em]' => $lg])>Associação dos Oficiais da Reserva do Exército</span>
        <span @class(['font-mono leading-none whitespace-nowrap text-gold-400 uppercase', 'mt-0.5 text-[0.52rem] tracking-[0.3em]' => ! $lg, 'mt-1.5 text-[0.72rem] tracking-[0.3em]' => $lg])>Rio Grande do Norte</span>
    </span>
</span>
