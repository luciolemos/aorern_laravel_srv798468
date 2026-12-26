<?php

namespace App\Models;

use App\Enums\SongGroup;
use App\Models\Concerns\DeletesReplacedUploads;
use App\Models\Concerns\RecordsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Hino ou canção da página Hinos e canções. A letra é texto simples: uma linha em branco separa as
 * estrofes, e uma linha entre colchetes no começo da estrofe dá o título dela ([Parte II], [Estribilho]).
 * Estrofe com título de estribilho ou refrão ganha destaque. Linha entre parênteses é indicação de canto.
 */
class Song extends Model
{
    use DeletesReplacedUploads, RecordsActivity;

    protected $guarded = ['id'];

    /** @var list<string> */
    protected array $uploadColumns = ['audio'];

    protected function casts(): array
    {
        return ['group' => SongGroup::class, 'is_published' => 'boolean', 'sort' => 'integer'];
    }

    protected static function booted(): void
    {
        static::creating(function (Song $song) {
            if (blank($song->slug)) {
                $base = Str::limit(Str::slug($song->title), 150, '') ?: 'cancao';
                $slug = $base;
                for ($i = 2; static::query()->where('slug', $slug)->exists(); $i++) {
                    $slug = $base.'-'.$i;
                }
                $song->slug = $slug;
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function audioUrl(): ?string
    {
        return filled($this->audio) ? Storage::disk('site')->url($this->audio) : null;
    }

    /** Autores numa linha: "Letra: X · Música: Y". */
    public function credits(): string
    {
        return collect(['Letra' => $this->lyrics_by, 'Música' => $this->music_by])
            ->filter()->map(fn ($name, $label) => "{$label}: {$name}")->implode(' · ');
    }

    /** Fonte que é um endereço da internet, para virar link. */
    public function sourceUrl(): ?string
    {
        return filter_var($this->source, FILTER_VALIDATE_URL) && str_starts_with((string) $this->source, 'http') ? $this->source : null;
    }

    /**
     * Estrofes da letra, na ordem.
     *
     * @return list<array{title: ?string, lines: list<string>, chorus: bool}>
     */
    public function stanzas(): array
    {
        $text = str_replace(["\r\n", "\r"], "\n", trim((string) $this->lyrics));
        $stanzas = [];

        foreach (preg_split('/\n\s*\n/', $text) as $block) {
            $lines = array_values(array_filter(array_map('trim', explode("\n", $block)), fn ($l) => $l !== ''));
            if ($lines === []) {
                continue;
            }

            $title = null;
            if (preg_match('/^\[(.+)\]$/u', $lines[0], $m)) {
                $title = trim($m[1]);
                array_shift($lines);
            }

            $stanzas[] = [
                'title' => $title,
                'lines' => $lines,
                'chorus' => $title !== null && preg_match('/^(estribilho|refr[ãa]o|coro)/iu', $title) === 1,
            ];
        }

        return $stanzas;
    }
}
