{{--
    Platina com a insígnia de posto de oficial do Exército, do Aspirante ao Coronel.
    Desenho próprio, fiel à disposição oficial:
      Asp Of  1 estrela lisa
      2º Ten  1 estrela com o Cruzeiro do Sul (centro azul)
      1º Ten  2 estrelas · Cap 3 estrelas
      Maj     2 estrelas + 1 composta (com resplendor dourado), de cima para baixo
      Ten Cel 1 estrela + 2 compostas · Cel 3 compostas
    Postos de general (que levam o brasão do Exército) e graduações de praça não têm platina aqui:
    o componente não desenha nada.
    Uso: <x-insignia :rank="$member->rank" class="h-20" />
--}}
@props(['rank'])
@php
    $layouts = [
        'Asp Of' => ['asp'],
        '2º Ten' => ['s'],
        '1º Ten' => ['s', 's'],
        'Cap' => ['s', 's', 's'],
        'Maj' => ['s', 's', 'c'],
        'Ten Cel' => ['s', 'c', 'c'],
        'Cel' => ['c', 'c', 'c'],
    ];
    $stars = $layouts[$rank] ?? null;

    // Estrela de 5 pontas em facetas (claras e escuras alternadas), centrada em (0,0).
    $pt = fn (float $r, float $deg) => sprintf('%.2f,%.2f', $r * cos(deg2rad($deg)), $r * sin(deg2rad($deg)));
    $facets = [];
    for ($i = 0; $i < 10; $i++) {
        $a = -90 + $i * 36;
        $r1 = $i % 2 === 0 ? 11 : 4.4;
        $r2 = $i % 2 === 0 ? 4.4 : 11;
        $facets[] = ['M0,0 L'.$pt($r1, $a).' L'.$pt($r2, $a + 36).'Z', $i % 2 === 0 ? '#f4f4f1' : '#b9b9b4'];
    }
    // Resplendor da estrela composta: 32 raios dourados.
    $rays = [];
    for ($i = 0; $i < 64; $i++) {
        $rays[] = $pt($i % 2 === 0 ? 15.5 : 11.5, -90 + $i * 5.625);
    }
    $sunburst = 'M'.implode(' L', $rays).'Z';
    // Cruzeiro do Sul no disco azul.
    $cruzeiro = [[0, -2], [0, 2.1], [-1.9, 0.1], [1.8, -0.4], [0.9, 1]];
    $slots = match (count($stars ?? [])) { 1 => [90], 2 => [90, 120], default => [60, 90, 120] };
@endphp

@if ($stars)
    <svg {{ $attributes->merge(['class' => 'h-20']) }} viewBox="0 0 60 150" role="img" aria-label="Insígnia de {{ $rank }}">
        <title>{{ $rank }}</title>
        {{-- platina --}}
        <path d="M4 18 L30 2 L56 18 L58 148 L2 148 Z" fill="#26341b" stroke="#c9a227" stroke-opacity=".55" stroke-width="1.2" stroke-linejoin="round"/>
        <path d="M8 20 L30 7 L52 20 L53.6 144 L6.4 144 Z" fill="none" stroke="#000" stroke-opacity=".18" stroke-width=".8"/>
        {{-- botão --}}
        <circle cx="30" cy="22" r="8" fill="#c9a227"/>
        <circle cx="30" cy="22" r="8" fill="none" stroke="#7f6312" stroke-width=".8"/>
        <circle cx="28" cy="20" r="3" fill="#ecd486" opacity=".7"/>

        @foreach ($stars as $i => $kind)
            <g transform="translate(30 {{ $slots[$i] }}) scale(1.18)">
                @if ($kind === 'c')
                    <path d="{{ $sunburst }}" fill="#d4ad2f" stroke="#8f7015" stroke-width=".35"/>
                @endif
                @foreach ($facets as [$d, $fill])
                    <path d="{{ $d }}" fill="{{ $fill }}"/>
                @endforeach
                <path d="M{{ implode(' L', array_map(fn ($k) => $pt($k % 2 === 0 ? 11 : 4.4, -90 + $k * 36), range(0, 9))) }}Z" fill="none" stroke="#6f6f6a" stroke-width=".45" stroke-linejoin="round"/>
                @if ($kind !== 'asp')
                    <circle r="3.5" fill="#1d4f9c" stroke="#fff" stroke-width=".5"/>
                    @foreach ($cruzeiro as [$x, $y])
                        <circle cx="{{ $x }}" cy="{{ $y }}" r=".42" fill="#fff"/>
                    @endforeach
                @endif
            </g>
        @endforeach
    </svg>
@endif
