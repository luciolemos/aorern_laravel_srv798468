{{-- Itens do menu do painel do associado (App\Support\MemberNav::groups), no menu lateral e no "Menu da área" do celular. --}}
<div class="space-y-4">
    @foreach ($groups as $group)
        <div>
            @if ($group['label'])
                <p class="px-3 pb-1 font-mono text-[0.65rem] tracking-[0.25em] text-gold-600 uppercase">// {{ $group['label'] }}</p>
            @endif
            <ul class="space-y-0.5">
                @foreach ($group['items'] as $item)
                    @php($on = $item['key'] === $current)
                    <li>
                        <a href="{{ route($item['route']) }}" @if ($on) aria-current="page" @endif
                            @class([
                                'flex items-center gap-2.5 rounded-md px-3 py-2 text-sm transition',
                                'bg-olive-800 font-semibold text-white' => $on,
                                'text-stone-700 hover:bg-stone-100 hover:text-olive-900' => ! $on,
                            ])>
                            @svg($item['icon'], 'size-5 shrink-0 '.($on ? 'text-gold-400' : 'text-olive-600'))
                            <span class="flex-1">{{ $item['label'] }}</span>
                            @if ($item['alert'])
                                <span @class([
                                    'rounded px-1.5 py-0.5 font-mono text-[0.6rem] font-bold tracking-wider uppercase',
                                    'bg-sky-100 text-sky-800' => $item['alert'] === 'Em conferência',
                                    'bg-amber-100 text-amber-900' => in_array($item['alert'], ['Vence logo'], true),
                                    'bg-red-100 text-red-800' => ! in_array($item['alert'], ['Em conferência', 'Vence logo'], true),
                                ])>{{ $item['alert'] }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</div>
