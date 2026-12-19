<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use App\Models\Concerns\DeletesReplacedUploads;
use App\Models\Concerns\OptimizesUploads;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/** Patrocinador/apoiador exibido no site. */
class Sponsor extends Model
{
    use DeletesReplacedUploads, OptimizesUploads, RecordsActivity;

    protected $guarded = ['id'];

    /** @var list<string> */
    protected array $uploadColumns = ['logo', 'banner'];

    /** @var array<string, array{0:int,1:?int,2:bool}> */
    protected array $uploadSizes = ['logo' => [480, null, false], 'banner' => [1600, null, false]];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function logoUrl(): string
    {
        return Storage::disk('site')->url($this->logo);
    }

    public function bannerUrl(): ?string
    {
        return filled($this->banner) ? Storage::disk('site')->url($this->banner) : null;
    }

    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $this->whatsapp);

        return $digits ? 'https://wa.me/'.(strlen($digits) <= 11 ? '55'.$digits : $digits) : null;
    }

    public function instagramUrl(): ?string
    {
        $handle = ltrim(trim((string) $this->instagram), '@');

        if ($handle === '') {
            return null;
        }

        return str_starts_with($handle, 'http') ? $handle : 'https://instagram.com/'.$handle;
    }
}
