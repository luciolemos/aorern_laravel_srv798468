<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use App\Enums\DigitalCardStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Carteirinha digital. Guarda um retrato (snapshot) dos dados no momento da emissão;
 * o QR code aponta para a página pública de validação (/carteirinha/validar/{token}).
 *
 * Número de série (number/code, ex.: 000002-AORE/RN): identifica o documento, enquanto a
 * matrícula identifica a pessoa. Sequencial, único e nunca reaproveitado, nem quando a
 * carteirinha é revogada. A autenticidade vem do token do QR code, não do número.
 */
class DigitalCard extends Model
{
    use RecordsActivity;

    protected $guarded = ['id'];

    public const NUMBER_SUFFIX = '-AORE/RN';

    protected function casts(): array
    {
        return [
            'number' => 'integer',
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

    /**
     * Status considerando a validade (uma carteirinha vencida aparece como expirada) e a anuidade: pelo
     * estatuto (Art. 96) a carteira vale enquanto o associado estiver em dia; com anuidade vencida, aparece
     * como suspensa até o pagamento ser confirmado.
     */
    public function effectiveStatus(): DigitalCardStatus
    {
        if ($this->status === DigitalCardStatus::Ativa && $this->valid_until?->endOfDay()->isPast()) {
            return DigitalCardStatus::Expirada;
        }

        if ($this->status === DigitalCardStatus::Ativa && $this->member && ! $this->member->isInGoodStanding()) {
            return DigitalCardStatus::Suspensa;
        }

        return $this->status;
    }

    public function validationUrl(): string
    {
        return route('card.validate', $this->token);
    }

    /** Ex.: 2 → "000002-AORE/RN". */
    public static function formatNumber(int $number): string
    {
        return str_pad((string) $number, 6, '0', STR_PAD_LEFT).self::NUMBER_SUFFIX;
    }

    public static function issueFor(Member $member, ?\DateTimeInterface $validUntil = null): self
    {
        return DB::transaction(function () use ($member, $validUntil) {
            $member->digitalCards()->active()->get()->each->revoke('Substituída por nova emissão.');

            // Lê o maior número com trava (FOR UPDATE) para duas emissões simultâneas não
            // pegarem o mesmo; o índice único em "number" é a segunda garantia.
            $number = (int) static::query()->lockForUpdate()->max('number') + 1;

            return static::createFor($member, $number, $validUntil);
        });
    }

    private static function createFor(Member $member, int $number, ?\DateTimeInterface $validUntil): self
    {
        return $member->digitalCards()->create([
            'number' => $number,
            'code' => static::formatNumber($number),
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

    /** Histórico: "Emitiu carteirinha" e "Revogou carteirinha". */
    protected function activityAction(string $event, array $changes): string
    {
        return match (true) {
            $event === 'created' => 'digital_card.issued',
            $event === 'updated' && $this->status === DigitalCardStatus::Revogada && isset($changes['status']) => 'digital_card.revoked',
            default => 'digital_card.'.$event,
        };
    }

    public function activitySubjectLabel(): ?string
    {
        return trim(($this->code ?: '#'.$this->getKey()).' · '.($this->member?->name ?? ''), ' ·');
    }
}
