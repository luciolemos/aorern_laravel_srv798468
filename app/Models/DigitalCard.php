<?php

namespace App\Models;

use App\Enums\DigitalCardStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Carteirinha digital. Guarda um retrato (snapshot) dos dados no momento da emissão;
 * o QR code aponta para a página pública de validação (/carteirinha/validar/{token}).
 */
class DigitalCard extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'status' => DigitalCardStatus::class,
            'issued_at' => 'datetime',
            'valid_until' => 'date',
            'revoked_at' => 'datetime',
            'snapshot' => 'array',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('status', DigitalCardStatus::Ativa);
    }

    /** Status considerando a validade (uma carteirinha vencida aparece como expirada). */
    public function effectiveStatus(): DigitalCardStatus
    {
        if ($this->status === DigitalCardStatus::Ativa && $this->valid_until?->endOfDay()->isPast()) {
            return DigitalCardStatus::Expirada;
        }

        return $this->status;
    }

    public function validationUrl(): string
    {
        return route('card.validate', $this->token);
    }

    public static function issueFor(Member $member, ?\DateTimeInterface $validUntil = null): self
    {
        $member->digitalCards()->active()->get()->each->revoke('Substituída por nova emissão.');

        return $member->digitalCards()->create([
            'code' => 'AORE-'.now()->format('Y').'-'.str_pad((string) $member->id, 5, '0', STR_PAD_LEFT).'-'.strtoupper(Str::random(4)),
            'token' => Str::random(48),
            'status' => DigitalCardStatus::Ativa,
            'issued_at' => now(),
            'valid_until' => $validUntil ?? now()->addYears(2)->endOfYear(),
            'snapshot' => [
                'name' => $member->name,
                'display_name' => $member->displayName(),
                'registration' => $member->registration,
                'category' => $member->category->getLabel(),
                'npor_year' => $member->npor_year,
                'branch' => $member->branch,
                'photo' => $member->photo,
            ],
        ]);
    }

    public function revoke(string $reason): void
    {
        $this->update([
            'status' => DigitalCardStatus::Revogada,
            'revoked_at' => now(),
            'revoke_reason' => $reason,
        ]);
    }
}
