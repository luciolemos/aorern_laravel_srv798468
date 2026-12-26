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
        $songs = Song::published()->orderBy('sort')->orderBy('title')->get();

        $groups = collect(SongGroup::cases())->mapWithKeys(function (SongGroup $group) use ($songs) {
            $items = $songs->where('group', $group)->map(fn (Song $s) => [
                'title' => $s->title,
                'credits' => $s->credits(),
                'url' => route('institutional.songs.show', $s),
                'audio' => filled($s->audio),
            ])->values();

            return [$group->getLabel() => $items];
        })->filter(fn ($items) => $items->isNotEmpty());

        return view('site.songs.index', ['groups' => $groups]);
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
