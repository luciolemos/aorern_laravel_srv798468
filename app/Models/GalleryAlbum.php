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

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }
}
