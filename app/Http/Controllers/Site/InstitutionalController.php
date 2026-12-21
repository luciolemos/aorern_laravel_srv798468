<?php

namespace App\Http\Controllers\Site;

use App\Enums\DocumentType;
use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\UsefulLink;
use App\Support\InstitutionalMenu;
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

    public function documents(Request $request): View
    {
        $type = DocumentType::tryFrom((string) $request->query('tipo'));

        return view('site.institutional.documents', [
            'documents' => Document::published()
                ->when($type, fn ($q) => $q->where('type', $type))
                ->orderBy('sort')->latest('published_on')
                ->get(),
            'type' => $type,
            'types' => Document::published()->distinct()->pluck('type')->map(fn ($t) => $t instanceof DocumentType ? $t : DocumentType::from($t)),
        ]);
    }
}
