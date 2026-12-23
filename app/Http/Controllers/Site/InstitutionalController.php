<?php

namespace App\Http\Controllers\Site;

use App\Enums\DocumentVisibility;
use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\StatuteVersion;
use App\Models\UsefulLink;
use App\Support\InstitutionalMenu;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Páginas institucionais (textos em config/institutional.php) e documentos oficiais. */
class InstitutionalController extends Controller
{
    public function index(): View
    {
        return view('site.institutional.index', [
            'groups' => InstitutionalMenu::groups(),
        ]);
    }

    public function show(string $page): View|RedirectResponse
    {
        $content = config("institutional.{$page}");
        abort_if(! is_array($content), 404);

        // Página fora do ar (ex.: selo, enquanto a marca não é definida): leva ao guia de identidade.
        if ($content['hidden'] ?? false) {
            return redirect()->route('brand');
        }

        // Página que aponta para outra do site (ex.: identidade visual → guia completo).
        if (filled($content['route'] ?? null)) {
            return redirect()->route($content['route'], status: 301);
        }

        // Links úteis: cadastrados no painel, em grupos; o destaque do topo conta quantos são.
        if ($content['useful_links'] ?? false) {
            $content['link_groups'] = UsefulLink::grouped();
            $total = $content['link_groups']->sum(fn ($group) => $group->links->count());
            $content['hero_highlights'] = array_map(
                fn (array $h) => ($h['count'] ?? false) ? ['value' => str_pad((string) $total, 2, '0', STR_PAD_LEFT)] + $h : $h,
                $content['hero_highlights'] ?? [],
            );
        }

        return view('site.institutional.show', [
            'slug' => $page,
            'page' => $content,
            'siblings' => InstitutionalMenu::pages()->where('group', $content['group']),
        ]);
    }

    public function documents(): View
    {
        return view('site.institutional.documents', [
            'folders' => Document::grouped(DocumentVisibility::Public),
        ]);
    }

    /**
     * Estatuto Social: a versão publicada mais recente. A equipe do painel pré-visualiza
     * rascunhos e versões anteriores com ?versao=ID. Sem versão publicada, vai aos documentos.
     */
    public function statute(Request $request): View|RedirectResponse
    {
        $current = StatuteVersion::current();
        $version = $current;

        if ($request->filled('versao')) {
            $staff = $request->user()?->canAccessPanel(Filament::getPanel('admin')) ?? false;
            abort_unless($staff, 404);
            $version = StatuteVersion::query()->findOrFail($request->integer('versao'));
        }

        if ($version === null) {
            return redirect()->route('institutional.documents');
        }

        $version->loadMissing('document');

        return view('site.institutional.statute', [
            'version' => $version,
            'statute' => $version->parsed(),
            'preview' => ! $version->is($current),
        ]);
    }
}
