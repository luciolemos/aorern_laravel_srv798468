<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Pasta de documentos (ex.: "Atas", "Estatuto e regimentos"), na ordem em que aparece no site. */
class DocumentFolder extends Model
{
    use RecordsActivity;

    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::creating(function (DocumentFolder $folder): void {
            $folder->sort ??= (int) static::max('sort') + 1;
        });
    }

    protected function casts(): array
    {
        return ['accountability' => 'boolean'];
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }
}
