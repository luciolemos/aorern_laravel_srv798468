<?php

namespace App\Http\Controllers\Site;

use App\Enums\SongGroup;
use App\Http\Controllers\Controller;
use App\Models\Song;
use Illuminate\View\View;

/**
 * Hinos e canções: hinos e canções militares, cadastrados no painel (Memória → Hinos e canções).
 * A Canção do NPOR e a Canção da AORE/RN ficam nas páginas institucionais delas, fora desta lista.
 */
class SongController extends Controller
{
    public function index(): View
    {
        // Lista única: hinos primeiro, depois as canções militares; dentro do grupo, pela ordem do painel.
        $order = array_flip(array_map(fn (SongGroup $g) => $g->value, SongGroup::cases()));
        $songs = Song::published()->orderBy('sort')->orderBy('title')->get()
            ->sortBy(fn (Song $s) => $order[$s->group->value])->values();

        $groups = collect(SongGroup::cases())
            ->mapWithKeys(fn (SongGroup $g) => [$g->value => ['label' => $g->getLabel(), 'count' => $songs->where('group', $g)->count()]])
            ->filter(fn (array $g) => $g['count'] > 0);

        return view('site.songs.index', ['songs' => $songs, 'groups' => $groups]);
    }

    public function show(Song $song): View
    {
        abort_unless($song->is_published, 404);

        $siblings = Song::published()->where('group', $song->group)->orderBy('sort')->orderBy('title')->get(['title', 'slug']);

        return view('site.songs.show', ['song' => $song, 'siblings' => $siblings]);
    }

    public function print(Song $song): View
    {
        abort_unless($song->is_published, 404);

        return view('print.song', ['song' => $song]);
    }
}
