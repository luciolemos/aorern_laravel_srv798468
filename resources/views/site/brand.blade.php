@php
    $olive = [
        ['50', '#F3F4EC', 'Fundos suaves'], ['100', '#E3E7D2', ''], ['200', '#C8D0AA', ''], ['300', '#A6B27A', 'Ícones no menu do painel'],
        ['400', '#85934F', ''], ['500', '#6A7A3B', 'Cantoneiras dos cartões'], ['600', '#556B2F', 'Destaque do painel'],
        ['700', '#435325', 'Botões principais'], ['800', '#343F1E', 'Quadrado dos ícones'], ['900', '#262E17', 'Topo das páginas, e-mail'],
        ['950', '#14180C', 'Cabeçalho, rodapé, títulos'],
    ];
    $gold = [
        ['300', '#ECD486', 'Apoio sobre fundo escuro'], ['400', '#DFBD4F', 'Destaques sobre fundo escuro'],
        ['500', '#C9A227', 'Botão "Filie-se", filetes'], ['600', '#A7841A', ''], ['700', '#7F6312', ''],
    ];
    $sand = [
        ['50', '#F8F6EF', 'Fundo geral'], ['100', '#F0ECDF', ''], ['200', '#E2DAC2', 'Bordas dos cartões'],
        ['300', '#CFC29C', 'Texto secundário no escuro'], ['400', '#B9A874', ''], ['500', '#9C8A55', ''], ['600', '#7C6C41', ''],
    ];
    $dark = fn (string $step) => in_array($step, ['500', '600', '700', '800', '900', '950'], true);
@endphp

<x-layouts.site title="Identidade visual" description="Manual de identidade visual da AORE/RN: marca, cores, tipografia, elementos gráficos e aplicações.">
    <div class="brand-manual">
        {{-- Capa --}}
        <section class="relative overflow-hidden bg-olive-950 text-white print:break-after-page">
            <div class="bg-topo pointer-events-none absolute inset-0"></div>
            <div class="bg-tactical-grid pointer-events-none absolute inset-0"></div>
            <div class="container-site relative py-20 sm:py-28">
                <p class="font-mono text-xs tracking-[0.3em] text-gold-400 uppercase">// Manual de marca · AORE/RN · {{ date('Y') }}</p>
                <h1 class="stencil mt-5 text-5xl leading-[1.02] sm:text-7xl">Identidade<br><span class="text-gold-400">visual</span></h1>
                <div class="gold-rule mt-7"></div>
                <p class="mt-7 max-w-2xl text-lg leading-relaxed text-sand-100/90">
                    Militar moderno: verde de campanha, dourado de insígnia, letras de estêncil e linhas retas.
                    Pouco enfeite, nada de brilho ou degradê colorido. Este guia vale para o site, o painel, os e-mails,
                    cartazes, redes sociais e apresentações.
                </p>
                <div class="mt-9 flex flex-col gap-3 sm:flex-row sm:flex-wrap print:hidden">
                    <button type="button" onclick="window.print()" class="btn-gold px-6 py-3 text-base">Salvar em PDF / imprimir</button>
                    <a href="#cores" class="btn-ghost-light px-6 py-3 text-base">Ver as cores</a>
                    <a href="#kit" class="btn-ghost-light px-6 py-3 text-base">Baixar kit de marca</a>
                </div>
                <nav class="mt-12 grid gap-x-8 gap-y-2 font-mono text-xs tracking-[0.2em] text-sand-300 uppercase sm:grid-cols-2 lg:grid-cols-4 print:hidden">
                    @foreach (['marca' => '01 · Marca', 'cores' => '02 · Cores', 'tipografia' => '03 · Tipografia', 'elementos' => '04 · Elementos', 'fotografia' => '05 · Fotografia', 'aplicacoes' => '06 · Aplicações', 'regras' => '07 · Faça e não faça', 'arquivos' => '08 · Arquivos'] as $id => $label)
                        <a href="#{{ $id }}" class="hover:text-gold-300">// {{ $label }}</a>
                    @endforeach
                </nav>
            </div>
        </section>

        {{-- 01 Marca --}}
        <section id="marca" class="container-site scroll-mt-24 py-16">
            <p class="kicker">// 01 · Marca</p>
            <h2 class="section-title mt-2">A marca</h2>
            <p class="mt-4 max-w-3xl text-stone-600">
                A marca é o nome <strong>"AORE/RN" em Saira Stencil One</strong>, com o nome por extenso e "Rio Grande do Norte" logo abaixo,
                <strong>sem ícone</strong>: é assim no site, no painel, nos e-mails e na assinatura de e-mail. O <strong>ícone "A" com cantoneiras de mira</strong>
                fica para onde o nome não cabe. Sigla sempre em maiúsculas, com barra e sem espaços.
                Use sempre os arquivos do <a href="#kit" class="font-semibold text-olive-700 underline decoration-gold-500 underline-offset-2 hover:text-olive-900">kit de marca</a>, sem redesenhar.
            </p>

            {{-- Versão principal --}}
            <div class="mt-10 grid gap-6 lg:grid-cols-2">
                <figure>
                    <div class="flex h-56 items-center justify-center bg-olive-950 px-8">
                        <img src="{{ asset('images/brand/kit/01-marca-nominal/aorern-nome-completo-negativo.svg') }}" alt="Marca: AORE/RN e o nome por extenso, em negativo" class="w-full max-w-sm">
                    </div>
                    <figcaption class="mt-2 font-mono text-xs tracking-wider text-stone-500 uppercase">Principal · fundo escuro (negativo)</figcaption>
                </figure>
                <figure>
                    <div class="card flex h-56 items-center justify-center px-8">
                        <img src="{{ asset('images/brand/kit/01-marca-nominal/aorern-nome-completo-positivo.svg') }}" alt="Marca: AORE/RN e o nome por extenso, em positivo" class="w-full max-w-sm">
                    </div>
                    <figcaption class="mt-2 font-mono text-xs tracking-wider text-stone-500 uppercase">Principal · fundo claro (positivo)</figcaption>
                </figure>
            </div>

            {{-- Outras versões --}}
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['01-marca-nominal/aorern-nome-negativo.svg', 'Só a sigla', 'Espaços pequenos, ou quando o nome por extenso já aparece perto.', 'h-9'],
                    ['02-horizontal/aorern-horizontal-negativo.svg', 'Com o ícone, lado a lado', 'Faixas, banners e impressos vistos de longe.', 'h-12'],
                    ['03-empilhado/aorern-empilhado-negativo.svg', 'Com o ícone, empilhada', 'Cartazes, camisetas, espaços quadrados.', 'h-24'],
                    ['04-icone/aorern-icone.svg', 'Ícone', 'Aba do navegador, celular e foto de perfil.', 'h-20'],
                ] as [$file, $label, $use, $h])
                    <figure class="flex flex-col">
                        <div class="flex h-36 items-center justify-center bg-olive-950 px-5">
                            <img src="{{ asset('images/brand/kit/'.$file) }}" alt="Marca: versão {{ mb_strtolower($label) }}" class="{{ $h }} max-w-full">
                        </div>
                        <figcaption class="mt-2">
                            <span class="block font-display text-base font-bold tracking-[0.1em] text-olive-900 uppercase">{{ $label }}</span>
                            <span class="block text-sm text-stone-600">{{ $use }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>

            <div class="mt-10 card flex flex-col gap-8 p-6 md:flex-row md:items-center">
                <div class="flex items-end gap-5">
                    <img src="{{ asset('images/brand/aorern-icone.svg') }}" alt="Ícone: A em estêncil com cantoneiras" class="size-28 rounded-[1.6rem]">
                    <img src="{{ asset('android-chrome-192x192.png') }}?v=2" alt="" class="size-16">
                    <img src="{{ asset('favicon-32x32.png') }}?v=2" alt="" class="size-8">
                    <img src="{{ asset('favicon-16x16.png') }}?v=2" alt="" class="size-4">
                </div>
                <div class="max-w-xl">
                    <p class="font-display text-lg font-bold tracking-[0.1em] text-olive-900 uppercase">Ícone</p>
                    <p class="mt-2 text-sm text-stone-600">
                        O "A" da marca, em estêncil dourado, num quadrado verde-oliva com as cantoneiras de mira. Vale sozinho só onde o nome
                        não cabe: aba do navegador, tela do celular e foto de perfil nas redes sociais. No site, no painel e nos e-mails ele não acompanha o nome. Nos tamanhos de 16 a 48 px, as cantoneiras ficam mais grossas.
                    </p>
                    <a href="{{ asset('images/brand/aorern-icone.svg') }}" download class="mt-3 inline-flex items-center gap-1 font-display text-sm font-semibold tracking-[0.12em] text-olive-700 uppercase hover:text-olive-900">@svg('heroicon-m-arrow-down-tray', 'size-4') Baixar SVG</a>
                </div>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-3">
                <div class="card p-6">
                    <p class="font-display text-lg font-bold tracking-[0.1em] text-olive-900 uppercase">Nome completo</p>
                    <p class="mt-2 text-sm text-stone-600">Associação dos Oficiais da Reserva do Exército do Rio Grande do Norte.</p>
                </div>
                <div class="card p-6">
                    <p class="font-display text-lg font-bold tracking-[0.1em] text-olive-900 uppercase">Área livre e cores</p>
                    <p class="mt-2 text-sm text-stone-600">Deixe em volta da marca uma margem livre de pelo menos a altura das letras de "AORE/RN". Em fundo claro, use o positivo; em fundo escuro, o negativo; em carimbo, gravação ou bordado, a versão em uma cor (preta ou branca).</p>
                </div>
                <div class="card p-6">
                    <p class="font-display text-lg font-bold tracking-[0.1em] text-olive-900 uppercase">Distintivo do NPOR</p>
                    <p class="mt-2 text-sm text-stone-600">Pertence ao NPOR, não à AORE/RN. Só em conteúdos sobre o NPOR.</p>
                </div>
            </div>
        </section>

        {{-- 02 Cores --}}
        <section id="cores" class="scroll-mt-24 bg-white py-16">
            <div class="container-site">
                <p class="kicker">// 02 · Cores</p>
                <h2 class="section-title mt-2">Verde, dourado e areia</h2>

                <div class="mt-8">
                    <p class="font-mono text-xs tracking-[0.2em] text-stone-500 uppercase">Proporção sugerida</p>
                    <div class="mt-2 flex h-14 overflow-hidden rounded-sm font-mono text-xs tracking-wider uppercase">
                        <div class="flex items-center border border-sand-200 bg-sand-50 px-4 text-stone-600" style="width:60%">60% areia / branco</div>
                        <div class="flex items-center bg-olive-700 px-4 text-white" style="width:30%">30% verde</div>
                        <div class="flex items-center bg-gold-500 px-3 text-olive-950" style="width:10%">10%</div>
                    </div>
                    <p class="mt-2 text-sm text-stone-600">O dourado é como a insígnia na farda: pouco e no lugar certo.</p>
                </div>

                @foreach ([['Verde-oliva', 'cor principal', $olive], ['Dourado', 'destaque, com moderação', $gold], ['Areia', 'fundos e bordas', $sand]] as [$name, $role, $scale])
                    <div class="mt-12">
                        <h3 class="font-display text-xl font-bold tracking-[0.1em] text-olive-900 uppercase">{{ $name }} <span class="font-mono text-xs font-normal tracking-[0.2em] text-stone-500">// {{ $role }}</span></h3>
                        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-6">
                            @foreach ($scale as [$step, $hex, $use])
                                <div class="overflow-hidden rounded-sm border border-sand-200 bg-white">
                                    <div class="flex h-20 items-end p-2" style="background: {{ $hex }}">
                                        <span @class(['font-mono text-[0.7rem] tracking-wider', 'text-white' => $dark($step) && $name !== 'Dourado' && $name !== 'Areia', 'text-olive-950' => ! ($dark($step) && $name !== 'Dourado' && $name !== 'Areia')])>{{ $step }}</span>
                                    </div>
                                    <div class="p-2">
                                        <p class="font-mono text-xs tracking-wider text-olive-950">{{ $hex }}</p>
                                        <p class="mt-0.5 min-h-8 text-[0.7rem] leading-tight text-stone-500">{{ $use }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="mt-12 grid gap-6 md:grid-cols-2">
                    <div class="card p-6">
                        <p class="font-display text-lg font-bold tracking-[0.1em] text-olive-900 uppercase">Contraste que funciona</p>
                        <div class="mt-4 grid gap-2 text-sm">
                            <div class="bg-olive-950 px-4 py-3 text-white">Branco sobre oliva 950</div>
                            <div class="bg-olive-900 px-4 py-3 text-gold-300">Ouro 300 sobre oliva 900</div>
                            <div class="bg-sand-50 px-4 py-3 text-olive-950 ring-1 ring-sand-200">Oliva 950 sobre areia 50</div>
                            <div class="bg-gold-500 px-4 py-3 font-semibold text-olive-950">Oliva 950 sobre ouro 500</div>
                        </div>
                    </div>
                    <div class="card p-6">
                        <p class="font-display text-lg font-bold tracking-[0.1em] text-red-800 uppercase">Evite</p>
                        <div class="mt-4 grid gap-2 text-sm">
                            <div class="px-4 py-3 text-white" style="background:#84cc16">Verde-limão ou verde neon</div>
                            <div class="bg-white px-4 py-3 text-gold-400 ring-1 ring-sand-200">Dourado sobre fundo claro (pouco contraste)</div>
                            <div class="bg-black px-4 py-3 text-white">Preto puro: use o oliva 950</div>
                            <div class="px-4 py-3 text-white" style="background:linear-gradient(90deg,#c9a227,#2563eb,#16a34a)">Degradês coloridos</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 03 Tipografia --}}
        <section id="tipografia" class="container-site scroll-mt-24 py-16">
            <p class="kicker">// 03 · Tipografia</p>
            <h2 class="section-title mt-2">Quatro fontes, quatro papéis</h2>
            <p class="mt-4 max-w-3xl text-stone-600">Todas livres (Open Font License) e incluídas no site. No máximo duas no mesmo bloco de texto.</p>

            <div class="mt-10 grid gap-6">
                @foreach ([
                    ['Saira Stencil One', 'Impacto', 'font-stencil text-5xl tracking-wider uppercase', 'Oficiais da reserva', 'Marca, títulos grandes, chamadas de cartaz. Sempre em maiúsculas. Nunca em texto corrido.', 'Instalar do Google Fonts'],
                    ['Saira Condensed 600 / 700', 'Comando', 'font-display text-4xl font-bold tracking-[0.12em] uppercase', 'Camaradagem · Tradição', 'Menu, botões, títulos de seção e de cartão, rótulos de formulário. Maiúsculas com espaçamento.', 'Arial Narrow'],
                    ['Saira', 'Leitura', 'font-sans text-xl', 'A AORE/RN congrega os oficiais R/2 formados pelo NPOR do 16º BI Mtz, preserva as tradições militares e mantém vivo o vínculo entre a reserva, a ativa e a sociedade potiguar.', 'Texto corrido, parágrafos, descrições. Normal, sem maiúsculas.', 'Arial'],
                    ['Share Tech Mono', 'Código', 'font-mono text-2xl tracking-[0.2em] uppercase', '// 01 · Matrícula 2008-15 · 05°47\'S 035°12\'W', 'Etiquetas de seção, datas, matrículas, coordenadas, rodapé. Maiúsculas e espaçada.', 'Courier New'],
                ] as [$font, $role, $class, $sample, $use, $fallback])
                    <div class="card grid gap-6 p-6 sm:p-8 lg:grid-cols-[1fr_2fr]">
                        <div>
                            <p class="font-mono text-xs tracking-[0.2em] text-gold-600 uppercase">// {{ $role }}</p>
                            <p class="mt-1 font-display text-2xl font-bold tracking-[0.08em] text-olive-950 uppercase">{{ $font }}</p>
                            <p class="mt-3 text-sm text-stone-600">{{ $use }}</p>
                            <p class="mt-3 font-mono text-[0.7rem] tracking-wider text-stone-500 uppercase">Alternativa no Word/PowerPoint: {{ $fallback }}</p>
                        </div>
                        <div class="flex flex-col justify-center gap-3 border-t border-sand-200 pt-6 text-olive-950 lg:border-t-0 lg:border-l lg:pt-0 lg:pl-8">
                            <p class="{{ $class }} leading-tight">{{ $sample }}</p>
                            <p class="{{ $class }} !text-base !leading-relaxed text-stone-500">ABCDEFGHIJKLMNOPQRSTUVWXYZ<br>abcdefghijklmnopqrstuvwxyz 0123456789 ÁÉÍÓÚ ÂÊÔ ÃÕ Ç</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-10 card p-6 sm:p-8">
                <p class="font-mono text-xs tracking-[0.2em] text-stone-500 uppercase">Hierarquia em uso</p>
                <p class="kicker mt-5">// 01 · Comunicação</p>
                <p class="stencil mt-2 text-4xl text-olive-950">Notícias</p>
                <div class="gold-rule mt-4"></div>
                <p class="mt-5 font-display text-xl font-bold tracking-[0.12em] text-olive-900 uppercase">Formatura da turma 2026</p>
                <p class="mt-2 max-w-2xl text-stone-600">A cerimônia reuniu associados de várias gerações no 16º BI Mtz, em Natal.</p>
                <p class="mt-3 font-mono text-xs tracking-[0.2em] text-stone-500 uppercase">12 out 2026 · Eventos</p>
            </div>
        </section>

        {{-- 04 Elementos --}}
        <section id="elementos" class="scroll-mt-24 bg-white py-16">
            <div class="container-site">
                <p class="kicker">// 04 · Elementos gráficos</p>
                <h2 class="section-title mt-2">Cantoneiras, filetes, mapa e toques militares</h2>

                <div class="mt-10 grid gap-6 lg:grid-cols-2">
                    <figure>
                        <div class="flex h-64 items-center justify-center bg-sand-50 p-8">
                            <div class="card w-full max-w-sm p-6">
                                <p class="font-display text-lg font-bold tracking-[0.1em] text-olive-900 uppercase">Cartão claro</p>
                                <p class="mt-2 text-sm text-stone-600">Cantoneira oliva 500, por dentro, 12 × 2 px. Borda areia 200 e cantos retos.</p>
                            </div>
                        </div>
                        <figcaption class="mt-2 font-mono text-xs tracking-wider text-stone-500 uppercase">Pilares, atalhos, formulários, logins</figcaption>
                    </figure>
                    <figure>
                        <div class="relative flex h-64 items-center justify-center overflow-hidden bg-olive-900 p-8">
                            <div class="bg-tactical-grid absolute inset-0"></div>
                            <div class="relative w-full max-w-sm bg-olive-950/80 p-6 ring-1 ring-gold-500/30">
                                <span class="absolute top-0 left-0 size-6 border-t-2 border-l-2 border-gold-500"></span>
                                <span class="absolute top-0 right-0 size-6 border-t-2 border-r-2 border-gold-500"></span>
                                <span class="absolute bottom-0 left-0 size-6 border-b-2 border-l-2 border-gold-500"></span>
                                <span class="absolute right-0 bottom-0 size-6 border-r-2 border-b-2 border-gold-500"></span>
                                <p class="font-display text-lg font-bold tracking-[0.1em] text-white uppercase">Moldura escura</p>
                                <p class="mt-2 text-sm text-sand-200">Cantoneira dourada maior, por fora. Só sobre fundo verde.</p>
                            </div>
                        </div>
                        <figcaption class="mt-2 font-mono text-xs tracking-wider text-stone-500 uppercase">Ficha de identificação, destaques</figcaption>
                    </figure>
                </div>

                <div class="mt-6 grid gap-6 md:grid-cols-3">
                    <div class="card p-6">
                        <p class="font-mono text-xs tracking-[0.2em] text-stone-500 uppercase">Filete com losango</p>
                        <div class="gold-rule mt-6"></div>
                        <p class="mt-6 text-sm text-stone-600">Abaixo de títulos grandes: fecha o título e abre o texto.</p>
                    </div>
                    <div class="card p-6">
                        <p class="font-mono text-xs tracking-[0.2em] text-stone-500 uppercase">Numeração de seção</p>
                        <p class="mt-5 font-mono text-sm tracking-[0.25em] text-gold-600 uppercase">// 02 · Filiação</p>
                        <p class="mt-5 text-sm text-stone-600">Tom de relatório ou ordem de operações.</p>
                    </div>
                    <div class="card p-6">
                        <p class="font-mono text-xs tracking-[0.2em] text-stone-500 uppercase">Ícones</p>
                        <div class="mt-4 flex gap-3">
                            @foreach (['heroicon-o-user-group', 'heroicon-o-flag', 'heroicon-o-shield-check', 'heroicon-o-book-open'] as $icon)
                                <span class="flex size-12 items-center justify-center rounded-sm bg-olive-800 text-gold-400 ring-1 ring-gold-500/30">@svg($icon, 'size-6')</span>
                            @endforeach
                        </div>
                        <p class="mt-4 text-sm text-stone-600">Heroicons "outline", dourado em quadrado oliva 800.</p>
                    </div>
                </div>

                <div class="mt-6 grid gap-6 md:grid-cols-2">
                    <figure>
                        <div class="relative h-48 overflow-hidden bg-olive-950">
                            <div class="bg-topo absolute inset-0"></div>
                            <div class="bg-tactical-grid absolute inset-0"></div>
                        </div>
                        <figcaption class="mt-2 font-mono text-xs tracking-wider text-stone-500 uppercase">Carta topográfica + grade tática · só no fundo escuro</figcaption>
                    </figure>
                    <div class="card p-6">
                        <p class="font-mono text-xs tracking-[0.2em] text-stone-500 uppercase">Botões</p>
                        <div class="mt-5 flex flex-wrap gap-3">
                            <span class="btn-primary">Principal</span>
                            <span class="btn-gold">Destaque</span>
                            <span class="btn-outline">Secundário</span>
                        </div>
                        <div class="mt-3 inline-flex bg-olive-950 p-3"><span class="btn-ghost-light">Sobre fundo escuro</span></div>
                        <p class="mt-4 text-sm text-stone-600">Cantos retos, Saira Condensed em maiúsculas espaçadas.</p>
                    </div>
                </div>

                {{-- Toques militares (ver docs/identidade-visual.md) --}}
                <h3 class="mt-14 font-display text-2xl font-bold tracking-[0.12em] text-olive-900 uppercase">Toques militares</h3>
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="card p-6">
                        <p class="font-mono text-xs tracking-[0.2em] text-stone-500 uppercase">Data-hora-grupo</p>
                        <x-dtg :at="now()" class="mt-5 block text-lg text-olive-900" />
                        <p class="mt-4 text-sm text-stone-600">Datas das notícias: dia, hora, fuso P (Natal), mês e ano, em mono.</p>
                    </div>
                    <div class="card p-6">
                        <p class="font-mono text-xs tracking-[0.2em] text-stone-500 uppercase">Contagem regressiva</p>
                        <div class="mt-5 flex flex-wrap gap-2">
                            <span class="rounded-sm bg-olive-900 px-2 py-1 font-mono text-xs tracking-[0.15em] text-gold-300">D-114</span>
                            <span class="rounded-sm bg-gold-500 px-2 py-1 font-mono text-xs font-bold tracking-[0.2em] text-olive-950">HOJE</span>
                        </div>
                        <p class="mt-4 text-sm text-stone-600">Datas militares do início: dias que faltam e, no dia, "HOJE" em dourado.</p>
                    </div>
                    <div class="card p-6">
                        <p class="font-mono text-xs tracking-[0.2em] text-stone-500 uppercase">Posto e nome</p>
                        <div class="mt-4 flex items-center gap-4">
                            <x-insignia rank="Cap" class="h-16 shrink-0" />
                            <p class="font-display text-lg font-bold tracking-[0.1em] text-olive-900">Cap L. LEMOS</p>
                        </div>
                        <p class="mt-4 text-sm text-stone-600">Platina do posto na Diretoria. Posto abreviado e nome em maiúsculas.</p>
                    </div>
                    <div class="card group p-6">
                        <p class="font-mono text-xs tracking-[0.2em] text-stone-500 uppercase">Mira e trava no alvo</p>
                        <x-icon.mira class="mt-4 size-12 text-olive-800 transition group-hover:text-gold-600" stroke-width="1.4" />
                        <p class="mt-4 text-sm text-stone-600">Passe o mouse: as cantoneiras avançam e ficam douradas, como um retículo travando.</p>
                    </div>
                    <div class="card grid gap-6 p-6 sm:col-span-2 lg:col-span-4 lg:grid-cols-[1fr_1.4fr] lg:items-center">
                        <div>
                            <p class="font-mono text-xs tracking-[0.2em] text-stone-500 uppercase">Teletipo · efeito de digitação</p>
                            <div class="mt-4 bg-olive-950 px-5 py-4 font-mono text-sm tracking-wider text-white uppercase" aria-hidden="true">
                                <span class="text-sand-300">Quadro</span> <span class="text-sand-300/50">····</span> Oficiais R/<span class="tw-cursor"></span>
                            </div>
                        </div>
                        <p class="text-sm text-stone-600">
                            A ficha de identificação do início se preenche letra a letra, com o cursor dourado no fim, como um terminal.
                            <strong>Use só num destaque curto</strong>, no máximo um por página: uma vez por visita, em até 4 segundos, e um clique completa na hora.
                            <strong>Nunca</strong> em textos longos, títulos de seção ou no que a pessoa precisa ler logo. O texto real fica na página desde o início,
                            para o Google e os leitores de tela, e quem pediu ao sistema para reduzir animações vê tudo pronto.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- 05 Fotografia --}}
        <section id="fotografia" class="container-site scroll-mt-24 py-16">
            <p class="kicker">// 05 · Fotografia e ilustração</p>
            <h2 class="section-title mt-2">Tropa brasileira, com licença</h2>
            <p class="mt-4 max-w-3xl text-stone-600">
                Fotos de tropa devem mostrar o <strong>Exército Brasileiro</strong>: camuflado, armamento e bandeira nacionais.
                Prefira cenas de campo, instrução e formação. Tratamento: leve sépia, menos saturação e mais contraste.
            </p>

            {{-- Sem fotos de exemplo: a página fica leve. Fontes e créditos aceitos: --}}
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['Associados e eventos da AORE/RN', 'Da associação', 'Crédito: "Foto: AORE/RN"'],
                    ['DECEx / Exército no Wikimedia Commons', 'CC0 · domínio público', 'Crédito opcional: "Foto: DECEx · Exército Brasileiro"'],
                    ['Perfil oficial do Exército no Flickr', 'CC BY 2.0 · livre com crédito', 'Crédito obrigatório: "Foto: Exército Brasileiro · CC BY 2.0"'],
                ] as [$source, $license, $credit])
                    <div class="card p-4">
                        <p class="text-sm font-semibold text-olive-950">{{ $source }}</p>
                        <p class="mt-1 font-mono text-[0.7rem] tracking-wider text-stone-500 uppercase">{{ $license }}</p>
                        <p class="mt-2 text-sm text-stone-600">{{ $credit }}</p>
                    </div>
                @endforeach
            </div>
            <p class="mt-6 text-sm text-stone-600"><strong>Não use</strong> fotos genéricas de bancos de imagem com tropas estrangeiras. Na dúvida sobre a licença, não use.</p>
        </section>

        {{-- 06 Aplicações --}}
        <section id="aplicacoes" class="scroll-mt-24 bg-white py-16">
            <div class="container-site">
                <p class="kicker">// 06 · Aplicações</p>
                <h2 class="section-title mt-2">Do site ao cartaz</h2>

                <div class="mt-10 grid gap-8 lg:grid-cols-2">
                    <figure>
                        <div class="overflow-hidden ring-1 ring-sand-200">
                            <div class="h-1 bg-gradient-to-r from-olive-600 via-gold-500 to-olive-600"></div>
                            <div class="flex items-center justify-between bg-olive-950 px-5 py-3">
                                <x-brand-lockup />
                                <span class="hidden gap-4 font-display text-xs font-semibold tracking-[0.14em] text-sand-100 uppercase sm:flex"><span class="text-gold-300">Início</span><span>Sobre</span><span>Notícias</span></span>
                                <span class="bg-gold-500 px-3 py-1 font-display text-xs font-semibold tracking-[0.14em] text-olive-950 uppercase">Filie-se</span>
                            </div>
                            <div class="relative bg-olive-900 px-5 py-8 text-white">
                                <div class="bg-topo absolute inset-0"></div>
                                <p class="relative font-mono text-[0.6rem] tracking-[0.3em] text-gold-400 uppercase">// Natal · RN</p>
                                <p class="stencil relative mt-2 text-3xl">Oficiais da reserva</p>
                            </div>
                        </div>
                        <figcaption class="mt-2 font-mono text-xs tracking-wider text-stone-500 uppercase">Site: cabeçalho e topo</figcaption>
                    </figure>

                    <figure>
                        <div class="bg-sand-50 p-5 ring-1 ring-sand-200">
                            <div class="-mx-5 border-b-[3px] border-gold-500 px-5 pb-4">
                                <div class="mx-auto max-w-sm"><img src="{{ asset('images/brand/email/aorern-email-cabecalho-nominal.png') }}" alt="AORE/RN" class="h-12 w-auto"></div>
                            </div>
                            <div class="mx-auto mt-4 max-w-sm border border-sand-200 bg-white p-5">
                                <p class="border-b-2 border-gold-500 pb-2 font-display text-lg font-bold tracking-[0.06em] text-olive-950 uppercase">Bem-vindo à AORE/RN!</p>
                                <p class="mt-3 text-sm text-stone-600">Sua filiação foi aprovada como Sócio Efetivo.</p>
                                <span class="mt-4 inline-block bg-olive-700 px-4 py-2 font-display text-xs font-bold tracking-[0.14em] text-white uppercase">Entrar na área do associado</span>
                            </div>
                        </div>
                        <figcaption class="mt-2 font-mono text-xs tracking-wider text-stone-500 uppercase">E-mail: a marca no topo, sobre fundo claro</figcaption>
                    </figure>

                    <figure>
                        <div class="relative mx-auto aspect-square max-w-md overflow-hidden bg-olive-950 p-8 text-white">
                            <div class="bg-topo absolute inset-0"></div>
                            <div class="bg-tactical-grid absolute inset-0"></div>
                            <div class="relative flex h-full flex-col">
                                <p class="font-mono text-xs tracking-[0.3em] text-gold-400 uppercase">// Evento · 12 out 2026</p>
                                <p class="stencil mt-auto text-5xl leading-[1.02]">Jantar<br>de <span class="text-gold-400">gala</span></p>
                                <div class="gold-rule mt-5"></div>
                                <p class="mt-5 text-sand-100/90">Clube Militar · Natal/RN · 20h</p>
                                <img src="{{ asset('images/brand/kit/01-marca-nominal/aorern-nome-completo-negativo.svg') }}" alt="AORE/RN" class="mt-6 h-12 w-auto self-start">
                            </div>
                        </div>
                        <figcaption class="mt-2 text-center font-mono text-xs tracking-wider text-stone-500 uppercase">Post de rede social (1:1)</figcaption>
                    </figure>

                    <figure>
                        <div class="overflow-hidden ring-1 ring-sand-200">
                            <div class="flex items-center justify-between bg-olive-950 px-5 py-3 shadow-[inset_0_3px_0_#c9a227]">
                                <span class="flex items-center gap-2 leading-none"><span><span class="block font-stencil text-lg tracking-wider text-white">AORE/RN</span><span class="font-mono text-[0.55rem] tracking-[0.2em] text-gold-300 uppercase">Painel administrativo</span></span></span>
                                <span class="text-right leading-tight"><span class="block font-display text-xs font-semibold tracking-[0.06em] text-white uppercase">Nome do usuário</span><span class="font-mono text-[0.55rem] tracking-[0.18em] text-gold-300 uppercase">Presidente</span></span>
                            </div>
                            <div class="flex">
                                <div class="w-40 shrink-0 space-y-1 bg-olive-900 p-3 font-display text-xs font-semibold tracking-[0.08em] uppercase">
                                    <p class="font-mono text-[0.55rem] tracking-[0.2em] text-gold-500">// Associados</p>
                                    <p class="border-l-2 border-gold-500 bg-gold-500/10 px-2 py-1 text-gold-300">Filiações</p>
                                    <p class="px-2 py-1 text-sand-100">Associados</p>
                                </div>
                                <div class="flex-1 bg-sand-50 p-4">
                                    <p class="font-display text-sm font-bold tracking-[0.06em] text-olive-950 uppercase">Filiações</p>
                                    <div class="mt-1 h-0.5 w-10 bg-gold-500"></div>
                                    <div class="card mt-3 h-14"></div>
                                </div>
                            </div>
                        </div>
                        <figcaption class="mt-2 font-mono text-xs tracking-wider text-stone-500 uppercase">Painel administrativo</figcaption>
                    </figure>
                </div>
            </div>
        </section>

        {{-- 07 Faça e não faça --}}
        <section id="regras" class="container-site scroll-mt-24 py-16">
            <p class="kicker">// 07 · Faça e não faça</p>
            <h2 class="section-title mt-2">Regras rápidas</h2>

            <div class="mt-10 grid gap-6 md:grid-cols-2">
                @foreach ([
                    ['"AORE/RN" em maiúsculas, com barra', '"Aore RN", "AORE-RN", "aore/rn"'],
                    ['Marca a partir dos arquivos do kit, com área livre em volta', 'Esticar, girar, trocar as cores ou redesenhar a marca com outra fonte'],
                    ['Stencil só em títulos curtos', 'Stencil em parágrafos'],
                    ['Dourado em detalhes: filetes, um botão, uma palavra', 'Grandes áreas douradas ou texto longo em dourado'],
                    ['Cantos retos e linhas finas', 'Cantos muito arredondados, sombras fortes, brilho'],
                    ['Fotos de tropa brasileira, com licença e crédito', 'Fotos de bancos de imagem com tropas estrangeiras'],
                    ['Frases curtas e diretas: "Prontos para servir"', 'Exclamações em série e maiúsculas para "gritar"'],
                    ['Carta topográfica suave sobre verde escuro', 'Textura topográfica sobre fundo claro ou atrás de texto longo'],
                    ['Nomes de pessoas em maiúsculas: "Cap L. LEMOS"', 'Nomes misturando caixas: "Cap l. Lemos", "Capitão L. lemos"'],
                    ['Datas no formato militar, em mono: "171430P DEZ 26"', 'Datas militares em fonte de título ou por extenso no meio de rótulos'],
                ] as [$do, $dont])
                    <div class="grid grid-cols-2 overflow-hidden rounded-sm border border-sand-200 bg-white text-sm">
                        <div class="border-r border-sand-200 p-4">
                            <p class="flex items-center gap-1.5 font-display text-xs font-bold tracking-[0.14em] text-olive-700 uppercase">@svg('heroicon-o-check-circle', 'size-4') Faça</p>
                            <p class="mt-2 text-stone-700">{{ $do }}</p>
                        </div>
                        <div class="bg-red-50/40 p-4">
                            <p class="flex items-center gap-1.5 font-display text-xs font-bold tracking-[0.14em] text-red-800 uppercase">@svg('heroicon-o-x-circle', 'size-4') Não faça</p>
                            <p class="mt-2 text-stone-700">{{ $dont }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 08 Arquivos --}}
        <section id="arquivos" class="scroll-mt-24 bg-white py-16">
            <div class="container-site">
                <p class="kicker">// 08 · Arquivos</p>
                <h2 class="section-title mt-2">Para baixar</h2>

                {{-- Kit de marca: todas as versões em SVG e PNG, avatares e capas (ver docs/identidade-visual.md) --}}
                <div id="kit" class="mt-8 scroll-mt-24 card p-6 sm:p-8">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                        <div class="max-w-2xl">
                            <p class="font-mono text-xs tracking-[0.25em] text-gold-600 uppercase">// Kit de marca · SVG + PNG</p>
                            <p class="mt-2 font-display text-2xl font-bold tracking-[0.06em] text-olive-950 uppercase">Tudo num arquivo só</p>
                            <ul class="mt-3 grid gap-1.5 text-sm text-stone-600">
                                <li><strong>Marca principal</strong> (AORE/RN com o nome por extenso, sem ícone), <strong>só a sigla</strong> e as versões <strong>com o ícone</strong>, lado a lado e empilhada.</li>
                                <li>Cada uma em <strong>positivo</strong> (fundo claro), <strong>negativo</strong> (fundo escuro), <strong>preto</strong> e <strong>branco</strong>.</li>
                                <li><strong>SVG</strong> para gráfica e <strong>PNG transparente</strong> em três larguras.</li>
                                <li><strong>Ícone</strong> de 64 a 1024 px, <strong>fotos de perfil</strong> para Instagram, WhatsApp e Facebook, e <strong>capas</strong> para Facebook, X, LinkedIn e YouTube.</li>
                                <li>Um <strong>LEIA-ME</strong> diz qual versão usar em cada caso.</li>
                            </ul>
                        </div>
                        <a href="{{ asset('images/brand/aorern-kit-de-marca.zip') }}" download class="btn-gold shrink-0 px-6 py-3 text-base">
                            @svg('heroicon-o-arrow-down-tray', 'size-5') Baixar kit · ZIP 2,7 MB
                        </a>
                    </div>
                    <div class="mt-8 grid items-stretch gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <figure class="flex flex-col">
                            <div class="flex flex-1 items-center justify-center border border-sand-200 bg-white p-6"><img src="{{ asset('images/brand/kit/01-marca-nominal/aorern-nome-completo-positivo.svg') }}" alt="Marca: AORE/RN e o nome por extenso" class="w-full"></div>
                            <figcaption class="mt-2 font-mono text-xs tracking-wider text-stone-500 uppercase">Marca principal · positivo</figcaption>
                        </figure>
                        <figure class="flex flex-col">
                            <div class="flex flex-1 items-center justify-center bg-olive-950 p-6"><img src="{{ asset('images/brand/kit/03-empilhado/aorern-empilhado-negativo.svg') }}" alt="Marca empilhada" class="h-28"></div>
                            <figcaption class="mt-2 font-mono text-xs tracking-wider text-stone-500 uppercase">Empilhada · negativo</figcaption>
                        </figure>
                        <figure class="flex flex-col">
                            <div class="flex flex-1 items-center justify-center border border-sand-200 bg-sand-50 p-6"><img src="{{ asset('images/brand/kit/05-redes-sociais/aorern-avatar-monograma-1080px.png') }}" alt="Foto de perfil para redes sociais" class="size-28 rounded-full"></div>
                            <figcaption class="mt-2 font-mono text-xs tracking-wider text-stone-500 uppercase">Foto de perfil · 1080 px</figcaption>
                        </figure>
                        <figure class="flex flex-col">
                            <div class="flex flex-1 items-center justify-center bg-olive-950"><img src="{{ asset('images/brand/aorern-capa-facebook-previa.webp') }}" alt="Capa para o Facebook" class="w-full" loading="lazy"></div>
                            <figcaption class="mt-2 font-mono text-xs tracking-wider text-stone-500 uppercase">Capa do Facebook</figcaption>
                        </figure>
                    </div>
                </div>

                @include('site._email-signature')

                @include('site._google-profile')

                {{-- Wallpapers: Carta de Muriú, gerada de dados abertos (ver tools/carta-topografica/muriu).
                     O ?v= fura o cache dos navegadores (7 dias): aumente-o ao trocar as imagens. --}}
                <div id="wallpapers" class="mt-8 scroll-mt-24 bg-olive-950 p-6 sm:p-8">
                    <p class="font-mono text-xs tracking-[0.25em] text-gold-300 uppercase">// Wallpapers · carta de Muriú</p>
                    <p class="mt-2 max-w-2xl text-sm text-sand-200">Uma carta topográfica do litoral de Muriú, em Ceará-Mirim/RN, como papel de parede, de uso livre: curvas de nível do relevo real, lagoas, litoral, estradas e nomes dos lugares, com quadrícula UTM de 1 km.</p>
                    <p class="mt-2 max-w-2xl font-mono text-[0.7rem] tracking-wider text-sand-300 uppercase">Relevo: SRTM · Dados: © colaboradores do <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener" class="underline decoration-gold-500/50 underline-offset-2 hover:text-gold-300">OpenStreetMap</a></p>
                    <div class="mt-6 grid items-start gap-6 md:grid-cols-[4fr_1fr]">
                        @foreach ([
                            ['computador-4k', 'Computador', '3840 × 2160 · PNG · 4,2 MB', 'aspect-video', ''],
                            ['celular', 'Celular', '1290 × 2796 · PNG · 2,1 MB', 'aspect-[1290/2796]', ''],
                        ] as [$file, $label, $meta, $ratio, $width])
                            <figure class="flex flex-col {{ $width }}">
                                <a href="{{ asset("images/wallpapers/carta-topografica-{$file}.png").'?v=2' }}" download="carta-topografica-{{ $file }}.png" class="block ring-1 ring-gold-500/30 transition hover:ring-gold-400">
                                    <img src="{{ asset("images/wallpapers/carta-topografica-{$file}-previa.webp").'?v=2' }}" alt="Wallpaper com a carta topográfica de Muriú para {{ mb_strtolower($label) }}" class="{{ $ratio }} w-full object-cover">
                                </a>
                                <figcaption class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                    <span>
                                        <span class="block font-display text-base font-bold tracking-[0.1em] text-white uppercase">{{ $label }}</span>
                                        <span class="block font-mono text-[0.7rem] tracking-wider text-sand-300 uppercase">{{ $meta }}</span>
                                    </span>
                                    <a href="{{ asset("images/wallpapers/carta-topografica-{$file}.png").'?v=2' }}" download="carta-topografica-{{ $file }}.png" class="btn-gold px-4 py-2 text-sm">
                                        @svg('heroicon-o-arrow-down-tray', 'size-4') Baixar
                                    </a>
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                </div>

                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ([
                        ['Saira Stencil One', 'https://fonts.google.com/specimen/Saira+Stencil+One'],
                        ['Saira Condensed', 'https://fonts.google.com/specimen/Saira+Condensed'],
                        ['Saira', 'https://fonts.google.com/specimen/Saira'],
                        ['Share Tech Mono', 'https://fonts.google.com/specimen/Share+Tech+Mono'],
                        ['Textura topográfica (SVG)', asset('images/textura-topografica.svg')],
                    ] as [$label, $href])
                        <a href="{{ $href }}" target="_blank" rel="noopener" class="card flex items-center justify-between gap-4 p-5 transition hover:shadow-md">
                            <span class="font-display text-base font-bold tracking-[0.08em] text-olive-900 uppercase">{{ $label }}</span>
                            @svg('heroicon-o-arrow-top-right-on-square', 'size-5 shrink-0 text-olive-600')
                        </a>
                    @endforeach
                </div>
                <p class="mt-8 font-mono text-xs tracking-[0.2em] text-stone-500 uppercase">// Versão em texto: Painel → Administração → Manuais → Identidade visual</p>
            </div>
        </section>
    </div>
</x-layouts.site>
