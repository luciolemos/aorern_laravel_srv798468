<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\Post;
use App\Support\InstitutionalMenu;
use Illuminate\Http\Response;

/**
 * /sitemap.xml para o Google Search Console: só páginas públicas (sem área do associado,
 * login, painel ou rascunhos). Notícias e álbuns entram sozinhos ao serem publicados.
 */
class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [['loc' => route('home'), 'priority' => '1.0']];

        foreach (['about', 'board', 'npor-classes', 'news.index', 'gallery.index', 'membership.create', 'contact', 'brand'] as $name) {
            $urls[] = ['loc' => route($name), 'priority' => '0.8'];
        }

        $urls[] = ['loc' => route('institutional.index'), 'priority' => '0.7'];
        $urls[] = ['loc' => route('institutional.documents'), 'priority' => '0.6'];
        if (\App\Support\InstitutionalMenu::hasStatute()) {
            $urls[] = ['loc' => route('institutional.statute'), 'priority' => '0.6'];
        }
        $urls[] = ['loc' => route('institutional.songs'), 'priority' => '0.6'];
        foreach (\App\Models\Song::published()->get(['slug', 'updated_at']) as $song) {
            $urls[] = ['loc' => route('institutional.songs.show', $song), 'lastmod' => $song->updated_at, 'priority' => '0.5'];
        }
        foreach (InstitutionalMenu::pages()->keys() as $slug) {
            $urls[] = ['loc' => InstitutionalMenu::url($slug), 'priority' => '0.6'];
        }

        foreach (Post::published()->latest('published_at')->get(['slug', 'updated_at']) as $post) {
            $urls[] = ['loc' => route('news.show', $post->slug), 'lastmod' => $post->updated_at, 'priority' => '0.6'];
        }

        $albums = GalleryAlbum::published()
            ->whereHas('photos', fn ($q) => $q->where('is_published', true))
            ->get(['slug', 'updated_at']);
        foreach ($albums as $album) {
            $urls[] = ['loc' => route('gallery.show', $album), 'lastmod' => $album->updated_at, 'priority' => '0.5'];
        }

        foreach (['privacy', 'terms'] as $name) {
            $urls[] = ['loc' => route($name), 'priority' => '0.3'];
        }

        return response()
            ->view('site.sitemap', ['urls' => collect($urls)->unique('loc')->values()])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
