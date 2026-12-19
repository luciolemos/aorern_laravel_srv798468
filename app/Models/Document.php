<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use App\Enums\DocumentType;
use App\Enums\PublicationStatus;
use App\Models\Concerns\DeletesReplacedUploads;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/** Documento institucional (estatuto, atas, ofícios, formulários, marca...). */
class Document extends Model
{
    use DeletesReplacedUploads, RecordsActivity;

    protected $guarded = ['id'];

    /** @var list<string> */
    protected array $uploadColumns = ['file'];

    protected function casts(): array
    {
        return [
            'type' => DocumentType::class,
            'status' => PublicationStatus::class,
            'published_on' => 'date',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', PublicationStatus::Published);
    }

    public function url(): ?string
    {
        if (filled($this->file)) {
            return Storage::disk('site')->url($this->file);
        }

        return $this->external_url ?: null;
    }

    public function extension(): ?string
    {
        return filled($this->file) ? strtoupper(pathinfo($this->file, PATHINFO_EXTENSION)) : null;
    }
}
