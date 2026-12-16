<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        return view('site.gallery.index', [
            'albums' => GalleryAlbum::published()->with('cover')
                ->whereHas('photos', fn ($q) => $q->where('is_published', true))
                ->withCount(['photos' => fn ($q) => $q->where('is_published', true)])
                ->orderBy('sort')->latest('event_date')
                ->get(),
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
