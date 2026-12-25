<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/** Álbum da galeria (um evento, uma solenidade, um encontro de turma). */
class GalleryAlbum extends Model
{
    use RecordsActivity;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'year' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function photos(): HasMany
    {
        return $this->hasMany(GalleryPhoto::class)->orderBy('sort');
    }

    public function cover(): HasOne
    {
        return $this->hasOne(GalleryPhoto::class)->ofMany(['sort' => 'min', 'id' => 'min'], fn ($q) => $q->where('is_published', true));
    }

    /** Turma do NPOR que aponta para este álbum (campo "Álbum da galeria" da turma). */
    public function nporClass(): HasOne
    {
        return $this->hasOne(NporClass::class, 'gallery_album_id');
    }

    /**
     * Ano do álbum, para ordenar e filtrar a galeria e para o selo: o campo Ano; se vazio, o da turma
     * que usa o álbum; senão, o da data do evento. Álbuns sem ano ficam no fim.
     */
    public function year(): ?int
    {
        return $this->getAttribute('year') ?: ($this->nporClass?->year ? (int) $this->nporClass->year : $this->event_date?->year);
    }

    /** Ano para mostrar junto do nome (título da página, topo): só se o nome ainda não o traz. */
    public function yearLabel(): ?int
    {
        $year = $this->year();

        return $year && ! str_contains($this->name, (string) $year) ? $year : null;
    }

    /** Álbum de turma do NPOR: ligado a uma turma ou com "Turma" no nome. */
    public function isClassAlbum(): bool
    {
        return $this->nporClass !== null || preg_match('/\bturma\b/iu', $this->name) === 1;
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }
}
