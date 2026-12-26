<?php

namespace App\Support;

use App\Models\StatuteVersion;
use Illuminate\Support\Collection;

/**
 * Menu das páginas institucionais (config/institutional.php), agrupado:
 * usado no megamenu do cabeçalho, no menu do celular e no índice de /institucional.
 */
class InstitutionalMenu
{
    /**
     * Endereço de uma página do config. Com 'route', a página aponta para outra do site (ex.:
     * identidade visual → guia completo em /identidade-visual) e o endereço dela redireciona para lá.
     */
    public static function url(string $slug): string
    {
        $route = config("institutional.{$slug}.route");

        return $route ? route($route) : route('institutional.show', $slug);
    }

    /** Página aberta agora (pelo endereço próprio ou pela rota para a qual aponta). */
    public static function isActive(string $slug): bool
    {
        $route = config("institutional.{$slug}.route");

        return $route
            ? request()->routeIs($route)
            : request()->routeIs('institutional.show') && request()->route('page') === $slug;
    }

    /** Páginas no ar (sem as marcadas com 'hidden'), com a chave = slug. */
    public static function pages(): Collection
    {
        return collect(config('institutional'))->reject(fn (array $p) => $p['hidden'] ?? false);
    }

    /**
     * Grupos na ordem de exibição: ['AORE/RN' => [['label', 'title', 'tagline', 'url', 'active'], ...], ...].
     * "Hinos e canções" e "Documentos oficiais" não são páginas do config, mas entram em "Símbolos".
     *
     * @return array<string, list<array{label: string, title: string, tagline: string, url: string, active: bool}>>
     */
    public static function groups(): array
    {
        $groups = [];
        foreach (static::pages() as $slug => $page) {
            $groups[$page['group']][] = [
                'label' => $page['menu'] ?? $page['title'],
                'title' => $page['title'],
                'tagline' => $page['tagline'] ?? '',
                'url' => static::url($slug),
                'active' => static::isActive($slug),
            ];
        }

        if (static::hasStatute()) {
            $groups['AORE/RN'][] = [
                'label' => 'Estatuto Social',
                'title' => 'Estatuto Social',
                'tagline' => 'O texto do Estatuto, com busca e impressão.',
                'url' => route('institutional.statute'),
                'active' => request()->routeIs('institutional.statute'),
            ];
        }

        $groups['Símbolos'][] = [
            'label' => 'Hinos e canções',
            'title' => 'Hinos e canções',
            'tagline' => 'Hinos nacionais e canções militares, com letra e áudio.',
            'url' => route('institutional.songs'),
            'active' => request()->routeIs('institutional.songs*'),
        ];

        $groups['Símbolos'][] = [
            'label' => 'Documentos oficiais',
            'title' => 'Documentos oficiais',
            'tagline' => 'Estatuto, atas, formulários e arquivos da marca.',
            'url' => route('institutional.documents'),
            'active' => request()->routeIs('institutional.documents'),
        ];

        return $groups;
    }

    /** Há versão do Estatuto publicada (uma consulta por requisição). */
    public static function hasStatute(): bool
    {
        $attributes = request()->attributes;
        if (! $attributes->has('statute.published')) {
            $attributes->set('statute.published', StatuteVersion::query()->whereNotNull('published_at')->exists());
        }

        return $attributes->get('statute.published');
    }
}
