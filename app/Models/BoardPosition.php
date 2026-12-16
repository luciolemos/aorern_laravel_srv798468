<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Cargo da diretoria (Presidente, Secretário, Conselheiro fiscal...). */
class BoardPosition extends Model
{
    protected $guarded = ['id'];

    public function memberships(): HasMany
    {
        return $this->hasMany(BoardMembership::class);
    }
}
