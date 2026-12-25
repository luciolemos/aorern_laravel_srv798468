<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Um dia em que o associado usou a área do associado (RecordMemberVisit). Só o dia: nada sobre páginas,
 * horários ou IP. Fica 12 meses e depois é apagado pelo model:prune (routes/console.php), como diz a
 * política de privacidade.
 */
class MemberVisit extends Model
{
    use MassPrunable;

    /** Meses que cada registro fica guardado. */
    public const KEEP_MONTHS = 12;

    public $timestamps = false;

    protected $fillable = ['member_id', 'visited_on'];

    protected function casts(): array
    {
        return ['visited_on' => 'date'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function prunable(): Builder
    {
        return static::query()->where('visited_on', '<', now()->subMonths(self::KEEP_MONTHS)->startOfMonth()->toDateString());
    }

    /** Registra o dia de hoje para o associado (uma vez por dia; repetir não faz nada). */
    public static function recordToday(int $memberId): void
    {
        static::query()->insertOrIgnore(['member_id' => $memberId, 'visited_on' => now()->toDateString()]);
    }
}
