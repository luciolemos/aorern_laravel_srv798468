<?php

namespace App\Models;

use App\Enums\DocumentVisibility;
use App\Models\Concerns\RecordsActivity;
use App\Support\StatuteDocument;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Uma versão do Estatuto Social (a original e cada reforma). A publicada mais recente é a
 * que vale no site; as anteriores ficam guardadas. O texto do site é referência: vale o
 * registrado em cartório, cujo PDF pode ser ligado pelo documento.
 */
class StatuteVersion extends Model
{
    use RecordsActivity;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'approved_on' => 'date',
            'registered_on' => 'date',
            'published_at' => 'datetime',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    /** A versão em vigor: a publicada mais recente. */
    public static function current(): ?self
    {
        return static::query()->whereNotNull('published_at')->latest('published_at')->latest('id')->first();
    }

    public function isCurrent(): bool
    {
        return $this->published_at !== null && static::current()?->is($this);
    }

    public function isDraft(): bool
    {
        return $this->published_at === null;
    }

    public function parsed(): StatuteDocument
    {
        return StatuteDocument::parse($this->body);
    }

    /** Endereço do PDF registrado, quando ligado a um documento público (a página é pública). */
    public function pdfUrl(): ?string
    {
        return $this->document?->visibility === DocumentVisibility::Public ? $this->document->url() : null;
    }
}
