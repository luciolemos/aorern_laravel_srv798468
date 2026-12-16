<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Livewire\Attributes\Url;

/**
 * Manuais em docs/ (Markdown) exibidos dentro do painel, para quem não abre arquivos no servidor.
 */
class Manual extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $navigationLabel = 'Manuais';

    protected static string|\UnitEnum|null $navigationGroup = 'Administração';

    protected static ?int $navigationSort = 90;

    protected static ?string $slug = 'manuais';

    protected static ?string $title = 'Manuais';

    protected string $view = 'filament.pages.manual';

    /** @var array<string, array{label: string, file: string}> */
    public const DOCS = [
        'painel' => ['label' => 'Manual do painel', 'file' => 'manual-do-administrador.md'],
        'identidade' => ['label' => 'Identidade visual', 'file' => 'identidade-visual.md'],
    ];

    #[Url]
    public string $doc = 'painel';

    public function getContent(): HtmlString
    {
        $doc = self::DOCS[$this->doc] ?? self::DOCS['painel'];
        $markdown = (string) @file_get_contents(base_path('docs/'.$doc['file']));

        return new HtmlString(Str::markdown($markdown, ['html_input' => 'strip', 'allow_unsafe_links' => false]));
    }
}
