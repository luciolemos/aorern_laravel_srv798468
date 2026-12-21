<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use App\Enums\BoardTermStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Mandato da diretoria. Só um mandato fica "em exercício" por vez.
 *
 * O período (ex.: "Mandato 2025–2026") vem das datas de início e fim. A coluna name guarda só o
 * nome da chapa, opcional (ex.: "AORE/RN unida, jamais será vencida").
 */
class BoardTerm extends Model
{
    use RecordsActivity;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'status' => BoardTermStatus::class,
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $term) {
            if ($term->status === BoardTermStatus::Active && $term->isDirty('status')) {
                static::where('status', BoardTermStatus::Active)
                    ->when($term->exists, fn ($q) => $q->whereKeyNot($term->getKey()))
                    ->get()
                    ->each(fn (self $other) => $other->update(['status' => BoardTermStatus::Archived]));
            }
        });

        // O cargo só dá acesso ao painel enquanto o mandato está em exercício.
        static::saved(function (self $term) {
            if ($term->wasChanged('status')) {
                $term->memberships()->with('member.user')->get()
                    ->each(fn (BoardMembership $m) => $m->member?->user?->syncBoardRole());
            }
        });
    }

    public static function current(): ?self
    {
        return static::where('status', BoardTermStatus::Active)->latest('starts_on')->first();
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(BoardMembership::class)->orderBy('sort')->orderBy('id');
    }

    /** Anos do mandato: "2025–2026"; "2025" se começa e termina no mesmo ano ou ainda sem fim. */
    public function period(): string
    {
        $start = $this->starts_on->format('Y');
        $end = $this->ends_on?->format('Y');

        return $end && $end !== $start ? $start.'–'.$end : $start;
    }

    /** "Mandato 2025–2026". */
    public function title(): string
    {
        return 'Mandato '.$this->period();
    }

    /** "Mandato 2025–2026 · Chapa "Nome"", ou só o título quando não há nome de chapa. */
    public function fullTitle(): string
    {
        return $this->title().(filled($this->name) ? ' · Chapa "'.$this->name.'"' : '');
    }

    public function activitySubjectLabel(): ?string
    {
        return $this->fullTitle();
    }
}
