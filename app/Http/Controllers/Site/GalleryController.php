<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        // Do ano mais recente para o mais antigo; no mesmo ano, a ordem do painel. Sem ano, no fim.
        $albums = GalleryAlbum::published()->with(['cover', 'nporClass'])
            ->whereHas('photos', fn ($q) => $q->where('is_published', true))
            ->withCount(['photos' => fn ($q) => $q->where('is_published', true)])
            ->get()
            ->sortBy([
                fn ($a, $b) => ($a->year() === null) <=> ($b->year() === null),
                fn ($a, $b) => $b->year() <=> $a->year(),
                fn ($a, $b) => $a->sort <=> $b->sort,
                fn ($a, $b) => strcoll($a->name, $b->name),
            ])
            ->values();

        return view('site.gallery.index', [
            'albums' => $albums,
            'groups' => collect([
                'turmas' => ['Turmas do NPOR', $albums->filter->isClassAlbum()->values()],
                'outros' => ['Eventos e acervo', $albums->reject->isClassAlbum()->values()],
            ])->filter(fn ($group) => $group[1]->isNotEmpty()),
        ]);
    }

    public function show(GalleryAlbum $album): View
    {
        abort_unless($album->is_published, 404);

        return view('site.gallery.show', [
            'album' => $album,
            'photos' => $album->photos()->where('is_published', true)->get(),
        ]);
    }
}
