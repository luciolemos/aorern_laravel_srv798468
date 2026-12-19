<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Menu das páginas institucionais (config/institutional.php), agrupado:
 * usado no megamenu do cabeçalho, no menu do celular e no índice de /institucional.
 */
class InstitutionalMenu
{
    /** Páginas no ar (sem as marcadas com 'hidden'), com a chave = slug. */
    public static function pages(): Collection
    {
        return collect(config('institutional'))->reject(fn (array $p) => $p['hidden'] ?? false);
    }

    /**
     * Grupos na ordem de exibição: ['AORE/RN' => [['label', 'title', 'tagline', 'url', 'active'], ...], ...].
     * "Documentos oficiais" não é página do config, mas entra em "Símbolos" (acervo).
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
                'url' => route('institutional.show', $slug),
                'active' => request()->routeIs('institutional.show') && request()->route('page') === $slug,
            ];
        }

        $groups['Símbolos'][] = [
            'label' => 'Documentos oficiais',
            'title' => 'Documentos oficiais',
            'tagline' => 'Estatuto, atas, formulários e arquivos da marca.',
            'url' => route('institutional.documents'),
            'active' => request()->routeIs('institutional.documents'),
        ];

        return $groups;
    }
}
