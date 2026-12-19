<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Cargo da diretoria (Presidente, Secretário, Conselheiro fiscal...).
 * "seats" é quantas pessoas podem ocupá-lo no mesmo mandato (padrão 1).
 */
class BoardPosition extends Model
{
    use RecordsActivity;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['seats' => 'integer'];
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(BoardMembership::class);
    }

    /** Ocupações deste cargo no mandato, sem contar a que está sendo editada. */
    public function occupiedIn(int $termId, ?int $exceptMembershipId = null): int
    {
        return $this->memberships()
            ->where('board_term_id', $termId)
            ->when($exceptMembershipId, fn ($q) => $q->whereKeyNot($exceptMembershipId))
            ->count();
    }
}
