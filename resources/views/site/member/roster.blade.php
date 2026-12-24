{{--
    Carômetro: associados ativos que aceitaram aparecer aos outros associados, por turma do NPOR.
    Busca e filtros por turma e arma pelo resources/js/app.js (data-link-list).
--}}
@php($mine = (string) $member->npor_year)
<x-layouts.member title="Carômetro" current="roster" lead="Os associados que aceitaram aparecer para os outros associados, por turma do NPOR e, dentro da turma, pelo número de aluno. Os que já partiram seguem com a turma, in memoriam.">
    <div class="space-y-8">
        @unless ($member->share_with_members)
            <form method="post" action="{{ route('member.privacy') }}" class="rounded-lg border border-gold-500/60 bg-gold-300/15 p-4 text-sm sm:flex sm:items-center sm:gap-4">
                @csrf @method('put')
                <input type="hidden" name="share_with_members" value="1">
                <p class="flex-1 text-stone-700"><strong>Você não aparece no carômetro.</strong> Ao ativar, os outros associados logados veem sua foto, posto e nome de guerra, arma, ano do NPOR e número de aluno, e também o dia e mês do seu aniversário (nunca o ano). Nada disso fica público no site, e você pode desligar quando quiser.</p>
                <button class="btn-primary mt-3 shrink-0 sm:mt-0">Aparecer no carômetro</button>
            </form>
        @endunless

        @if ($classes->isEmpty())
            <p class="card p-6 text-stone-600">Nenhum associado aparece no carômetro ainda.</p>
        @else
            <div data-link-list data-link-noun="associado|associados" class="space-y-8">
                <div class="flex flex-col gap-3 sm:flex-row">
                    <label class="relative block flex-1">
                        <span class="sr-only">Buscar associado</span>
                        @svg('heroicon-o-magnifying-glass', 'pointer-events-none absolute top-1/2 left-3 size-5 -translate-y-1/2 text-stone-400')
                        <input type="search" data-link-search placeholder="Buscar por nome, nome de guerra ou posto" autocomplete="off"
                            class="w-full rounded-lg border border-stone-300 bg-white h-11 py-0 pr-3 pl-10 text-stone-800 focus:border-olive-500 focus:ring-olive-500">
                    </label>
                    @if ($classes->count() > 1)
                        <label class="block sm:w-52">
                            <span class="sr-only">Turma</span>
                            <select data-link-select="year" class="w-full rounded-lg border border-stone-300 bg-white h-11 py-0 text-stone-800 focus:border-olive-500 focus:ring-olive-500">
                                <option value="">Todas as turmas</option>
                                @foreach ($classes->keys()->filter(fn ($year) => $year !== '') as $year)
                                    <option value="{{ $year }}">NPOR {{ $year }}{{ (string) $year === $mine ? ' (minha turma)' : '' }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif
                    @if ($branches->count() > 1)
                        <label class="block sm:w-52">
                            <span class="sr-only">Arma, quadro ou serviço</span>
                            <select data-link-select="branch" class="w-full rounded-lg border border-stone-300 bg-white h-11 py-0 text-stone-800 focus:border-olive-500 focus:ring-olive-500">
                                <option value="">Todas as armas</option>
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch }}">{{ $branch }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif
                </div>

                @foreach ($classes as $year => $people)
                    @php($key = $year === '' ? 'sem-ano' : $year)
                    <section data-link-group="{{ $key }}" aria-labelledby="turma-{{ $key }}">
                        <div class="flex items-baseline gap-3 border-b-2 border-olive-900 pb-2">
                            <h2 id="turma-{{ $key }}" class="font-display text-xl font-semibold tracking-wider text-olive-900 uppercase">
                                {{ $year === '' ? 'Turma não informada' : 'Turma NPOR '.$year }}
                                @if ($year !== '' && (string) $year === $mine)<span class="ml-2 align-middle font-mono text-xs font-normal tracking-widest text-gold-600">MINHA TURMA</span>@endif
                            </h2>
                            <span class="ml-auto hidden font-mono text-xs text-stone-500 sm:inline" data-link-count>{{ $people->count() }} {{ $people->count() === 1 ? 'associado' : 'associados' }}</span>
                            {{-- No celular: posição na faixa deslizante (atualizada pelo app.js). --}}
                            <span class="ml-auto font-mono text-xs text-stone-500 sm:hidden" data-roster-position aria-live="polite">1 / {{ $people->count() }}</span>
                        </div>
                        {{-- Celular: faixa que desliza para o lado, um card por vez (85% da largura, a beirada do próximo aparece).
                             Tablet e computador: grade. A ordem é a do número de aluno, crescente. --}}
                        <ul data-roster-strip class="-mx-4 mt-5 flex snap-x snap-mandatory scroll-px-4 gap-3 overflow-x-auto px-4 pb-3 [scrollbar-width:none] sm:mx-0 sm:grid sm:grid-cols-3 sm:gap-4 sm:overflow-visible sm:px-0 sm:pb-0 lg:grid-cols-4 xl:grid-cols-5 [&::-webkit-scrollbar]:hidden">
                            @foreach ($people as $p)
                                @php($me = $p->id === $member->id)
                                @php($memoriam = $p->isDeceased())
                                @php($seats = $p->boardMemberships->map(fn ($s) => $s->position?->name)->filter())
                                <li data-link-item data-year="{{ $year }}" data-branch="{{ $p->branch }}"
                                    data-search="{{ Str::lower(Str::ascii(collect([$p->rank, $p->war_name, $p->name, $p->branch, $seats->implode(' '), $memoriam ? 'in memoriam falecido' : null])->filter()->implode(' '))) }}"
                                    @class(['card flex w-[85%] shrink-0 snap-start flex-col p-3 sm:w-auto', 'ring-2 ring-gold-500' => $me])>
                                    <div class="relative aspect-[4/5] overflow-hidden rounded-sm bg-olive-100">
                                        @if ($p->photoUrl())
                                            <img src="{{ $p->photoUrl() }}" alt="Foto de {{ $p->displayName() }}" @class(['size-full object-cover', 'grayscale' => $memoriam]) loading="lazy">
                                        @else
                                            <span class="flex size-full items-center justify-center text-olive-400">@svg('heroicon-o-user', 'size-16')</span>
                                        @endif
                                        @if ($memoriam)
                                            <span class="absolute top-2 left-2 hidden rounded-sm bg-stone-950/85 px-1.5 py-0.5 font-mono text-xs tracking-wider text-sand-200 sm:block">IN MEMORIAM</span>
                                        @elseif ($p->military_number)
                                            <span class="absolute top-2 left-2 hidden rounded-sm bg-olive-950/85 px-1.5 py-0.5 font-mono text-xs tracking-wider text-gold-300 sm:block">Al {{ $p->military_number }}</span>
                                        @endif
                                        @if ($me)
                                            <span class="absolute top-2 right-2 hidden rounded-sm bg-gold-500 px-1.5 py-0.5 font-mono text-xs font-bold tracking-widest text-olive-950 sm:block">VOCÊ</span>
                                        @endif
                                    </div>
                                    {{-- No celular a foto é pequena: número, in memoriam e "você" ficam numa linha abaixo dela, sem cobrir o rosto. --}}
                                    @if ($p->military_number || $memoriam || $me)
                                        <div class="mt-2 flex flex-wrap gap-1 font-mono text-[11px] leading-none tracking-wider sm:hidden">
                                            @if ($p->military_number)<span class="rounded-sm bg-olive-950 px-1.5 py-1 text-gold-300">Al {{ $p->military_number }}</span>@endif
                                            @if ($memoriam)<span class="rounded-sm bg-stone-800 px-1.5 py-1 text-sand-200">IN MEMORIAM</span>@endif
                                            @if ($me)<span class="rounded-sm bg-gold-500 px-1.5 py-1 font-bold text-olive-950">VOCÊ</span>@endif
                                        </div>
                                    @endif
                                    <div class="mt-2 flex flex-1 items-start gap-2 sm:mt-3">
                                        <div class="min-w-0 flex-1">
                                            <p class="font-display text-base leading-tight font-semibold tracking-wide text-olive-950 uppercase">{{ $p->displayName() }}</p>
                                            @if ($p->displayName() !== $p->name)<p class="mt-0.5 text-xs text-stone-500">{{ $p->name }}</p>@endif
                                            {{-- In memoriam, o número de aluno sai da foto e vem para cá (no celular ele já está na linha de selos). --}}
                                            @if ($memoriam && $p->military_number)
                                                <p class="mt-1 hidden text-xs text-stone-600 sm:block">Al {{ $p->military_number }}</p>
                                            @endif
                                            @foreach ($seats as $seat)
                                                <p class="mt-1.5 inline-block rounded-sm bg-olive-900 px-1.5 py-0.5 text-[11px] font-semibold tracking-wide text-gold-300 uppercase">{{ $seat }}</p>
                                            @endforeach
                                        </div>
                                        @unless ($me)
                                            @if ($url = $p->whatsappForMembers('Olá, '.$p->displayName().'!'))
                                                @include('site.member._whatsapp-link', ['url' => $url, 'title' => 'Chamar '.$p->displayName().' no WhatsApp'])
                                            @endif
                                        @endunless
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach

                <p data-link-empty hidden class="card p-6 text-stone-600">Nenhum associado encontrado com esses filtros.</p>
            </div>
        @endif
    </div>
</x-layouts.member>
