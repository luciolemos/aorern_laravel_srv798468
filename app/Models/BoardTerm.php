<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use App\Enums\BoardTermStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Mandato da diretoria. Só um mandato fica "em exercício" por vez. */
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

    public function period(): string
    {
        return $this->starts_on->format('Y').($this->ends_on ? '–'.$this->ends_on->format('Y') : '');
    }
}
