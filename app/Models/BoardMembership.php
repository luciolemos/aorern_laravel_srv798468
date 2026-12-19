<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Associado num cargo de um mandato. O cargo pode conceder acesso ao painel
 * (operador ou gerente): User::syncBoardRole() aplica o maior perfil ativo.
 */
class BoardMembership extends Model
{
    use RecordsActivity;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['panel_role' => UserRole::class];
    }

    protected static function booted(): void
    {
        static::saved(function (self $membership) {
            $membership->member?->user?->syncBoardRole();

            if ($membership->wasChanged('member_id') && $membership->getOriginal('member_id')) {
                Member::find($membership->getOriginal('member_id'))?->user?->syncBoardRole();
            }
        });

        static::deleted(fn (self $membership) => $membership->member?->user?->syncBoardRole());
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(BoardTerm::class, 'board_term_id');
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(BoardPosition::class, 'board_position_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function activitySubjectLabel(): ?string
    {
        return trim(($this->member?->name ?? '').' · '.($this->position?->name ?? ''), ' ·') ?: '#'.$this->getKey();
    }
}
