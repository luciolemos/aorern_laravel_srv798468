<?php

namespace App\Models;

use App\Models\Concerns\DeletesReplacedUploads;
use App\Models\Concerns\OptimizesUploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class GalleryPhoto extends Model
{
    use DeletesReplacedUploads, OptimizesUploads;

    protected $guarded = ['id'];

    /** @var list<string> */
    protected array $uploadColumns = ['image'];

    /** @var array<string, array{0:int,1:?int,2:bool}> */
    protected array $uploadSizes = ['image' => [1920, null, false]];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(GalleryAlbum::class, 'gallery_album_id');
    }

    public function url(): string
    {
        return Storage::disk('site')->url($this->image);
    }
}
