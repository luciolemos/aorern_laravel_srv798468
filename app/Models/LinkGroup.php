<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Grupo da página de links úteis (ex.: "AOREs do Brasil"). */
class LinkGroup extends Model
{
    use RecordsActivity;

    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::creating(function (LinkGroup $group): void {
            $group->sort ??= (int) static::max('sort') + 1;
        });
    }

    public function links(): HasMany
    {
        return $this->hasMany(UsefulLink::class);
    }
}
