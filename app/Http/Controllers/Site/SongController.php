<?php

namespace App\Http\Controllers\Site;

use App\Enums\SongGroup;
use App\Http\Controllers\Controller;
use App\Models\Song;
use App\Support\InstitutionalMenu;
use Illuminate\View\View;

/**
 * Hinos e canções: hinos nacionais, canções militares e canções da casa, cadastrados no painel
 * (Memória → Hinos e canções). A Canção do NPOR e a Canção da AORE/RN continuam como páginas
 * institucionais (têm conteúdo além da letra) e entram na lista como links.
 */
class SongController extends Controller
{
    /** Páginas institucionais listadas junto das canções da casa. */
    private const INSTITUTIONAL = ['npor-cancao', 'cancao-aorern'];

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

            if ($group === SongGroup::House) {
                $pages = InstitutionalMenu::pages();
                foreach (self::INSTITUTIONAL as $slug) {
                    if ($pages->has($slug)) {
                        $items->push([
                            'title' => $pages[$slug]['title'],
                            'credits' => $pages[$slug]['tagline'] ?? '',
                            'url' => InstitutionalMenu::url($slug),
                            'audio' => filled($pages[$slug]['audio_url'] ?? null),
                        ]);
                    }
                }
            }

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
