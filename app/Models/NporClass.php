<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use App\Enums\MemberStatus;
use App\Models\Concerns\DeletesReplacedUploads;
use App\Models\Concerns\OptimizesUploads;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/** Turma do NPOR do 16º BI Mtz (um ano de formação). Os associados se ligam a ela pelo npor_year. */
class NporClass extends Model
{
    use DeletesReplacedUploads, OptimizesUploads, RecordsActivity;

    protected $guarded = ['id'];

    /** @var list<string> */
    protected array $uploadColumns = ['photo'];

    /** @var array<string, array{0:int,1:int|null,2:bool}> */
    protected array $uploadSizes = ['photo' => [1600, null, false]];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class, 'npor_year', 'year');
    }

    public function activeMembers(): HasMany
    {
        return $this->members()->where('status', MemberStatus::Ativo);
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(GalleryAlbum::class, 'gallery_album_id');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function photoUrl(): ?string
    {
        return filled($this->photo) ? Storage::disk('site')->url($this->photo) : null;
    }

    public function title(): string
    {
        return 'Turma '.$this->year;
    }
}
