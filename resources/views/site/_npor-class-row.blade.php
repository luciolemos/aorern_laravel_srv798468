{{-- Linha de uma turma em /turmas: ano, nome, associados e indicação de foto/álbum. Recebe $t, $class e $album. --}}
<span class="w-[4.75rem] shrink-0 font-stencil text-3xl leading-none text-olive-900 sm:w-28 sm:text-4xl">{{ $t['year'] }}</span>
<span class="min-w-0 flex-1">
    <span class="block font-display text-base font-semibold tracking-[0.1em] text-olive-950 uppercase sm:text-lg">{{ $class?->name ?: 'Turma '.$t['year'] }}</span>
    <span class="mt-0.5 flex flex-wrap items-center gap-x-4 gap-y-1 font-mono text-[0.7rem] tracking-[0.12em] text-olive-700 uppercase">
        <span class="inline-flex items-center gap-1.5">
            @svg('heroicon-o-user-group', 'size-4 text-gold-600')
            {{ $t['members'] > 0 ? $t['members'].' '.($t['members'] === 1 ? 'associado' : 'associados') : 'Nenhum associado ainda' }}
        </span>
        @if ($class?->photoUrl())
            <span class="inline-flex items-center gap-1.5">@svg('heroicon-o-camera', 'size-4 text-gold-600') Foto</span>
        @endif
        @if ($album)
            <span class="inline-flex items-center gap-1.5">@svg('heroicon-o-photo', 'size-4 text-gold-600') Álbum</span>
        @endif
    </span>
</span>
