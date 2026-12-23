<?php

namespace App\Support;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Lê o texto do Estatuto (Markdown simples, uma linha por parágrafo) e o separa em partes,
 * capítulos e artigos, para o sumário, a busca e o endereço de cada artigo (#art-96).
 *
 * Convenções do texto:
 *  - "# TÍTULO" abre uma parte (ex.: "DA ASSOCIAÇÃO E SEUS FINS");
 *  - "## CAPÍTULO I — Dos Objetivos" abre um capítulo (rótulo — título);
 *  - linha que começa com "**Art. 4º**" ou "**Artigo 43**" abre um artigo;
 *  - as demais linhas são parágrafos, incisos e alíneas do artigo em curso;
 *  - "---" separa o fecho (local, data e assinaturas).
 */
class StatuteDocument
{
    /**
     * @param  list<array{id: string, label: string, title: string, part: ?string, intro: list<HtmlString>, articles: list<array{number: int, id: string, label: string, paragraphs: list<HtmlString>, text: string}>}>  $chapters
     * @param  list<HtmlString>  $preamble
     * @param  list<HtmlString>  $closing
     */
    public function __construct(
        public readonly array $chapters,
        public readonly array $preamble,
        public readonly array $closing,
    ) {}

    public static function parse(?string $markdown): self
    {
        $chapters = [];
        $preamble = [];
        $closing = [];
        $part = null;
        $inClosing = false;
        $chapter = null;
        $article = null;

        $flushArticle = function () use (&$chapter, &$article): void {
            if ($article !== null && $chapter !== null) {
                $chapter['articles'][] = $article;
            }
            $article = null;
        };
        $flushChapter = function () use (&$chapters, &$chapter, $flushArticle): void {
            $flushArticle();
            if ($chapter !== null) {
                $chapters[] = $chapter;
            }
            $chapter = null;
        };

        foreach (preg_split('/\R/u', (string) $markdown) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            if ($line === '---') {
                $flushChapter();
                $inClosing = true;

                continue;
            }

            if ($inClosing) {
                $closing[] = self::inline($line);

                continue;
            }

            if (preg_match('/^#\s+(.+)$/u', $line, $m)) {
                $flushChapter();
                $part = trim($m[1]);

                continue;
            }

            if (preg_match('/^##\s+(.+)$/u', $line, $m)) {
                $flushChapter();
                [$label, $title] = array_pad(preg_split('/\s+[—–]\s+/u', trim($m[1]), 2), 2, '');
                $chapter = [
                    'id' => 'cap-'.(count($chapters) + 1),
                    'label' => trim($label),
                    'title' => trim($title),
                    'part' => $part,
                    'intro' => [],
                    'articles' => [],
                ];
                $part = null;

                continue;
            }

            if (preg_match('/^\*\*(?:Art\.|Artigo)\s*(\d+)/u', $line, $m)) {
                $flushArticle();
                $chapter ??= ['id' => 'cap-'.(count($chapters) + 1), 'label' => '', 'title' => '', 'part' => $part, 'intro' => [], 'articles' => []];
                $article = [
                    'number' => (int) $m[1],
                    'id' => 'art-'.(int) $m[1],
                    'label' => 'Art. '.(int) $m[1],
                    'paragraphs' => [self::inline($line)],
                    'text' => self::plain($line),
                ];

                continue;
            }

            if ($article !== null) {
                $article['paragraphs'][] = self::inline($line);
                $article['text'] .= ' '.self::plain($line);
            } elseif ($chapter !== null) {
                $chapter['intro'][] = self::inline($line);
            } else {
                $preamble[] = self::inline($line);
            }
        }

        $flushChapter();

        return new self($chapters, $preamble, $closing);
    }

    /** Quantos artigos o texto tem. */
    public function articleCount(): int
    {
        return array_sum(array_map(fn (array $c) => count($c['articles']), $this->chapters));
    }

    /** "Arts. 1 a 3", para o sumário. */
    public static function range(array $chapter): string
    {
        $numbers = array_column($chapter['articles'], 'number');
        if ($numbers === []) {
            return '';
        }

        return count($numbers) === 1 ? 'Art. '.$numbers[0] : 'Arts. '.min($numbers).' a '.max($numbers);
    }

    /** Linha em Markdown → HTML em linha, sem HTML cru nem links inseguros. */
    private static function inline(string $line): HtmlString
    {
        return new HtmlString(trim(Str::inlineMarkdown($line, ['html_input' => 'escape', 'allow_unsafe_links' => false])));
    }

    /** Texto puro (minúsculo e sem acentos) para a busca. */
    private static function plain(string $line): string
    {
        return Str::lower(Str::ascii(str_replace(['**', '\\-'], ['', '-'], $line)));
    }
}
