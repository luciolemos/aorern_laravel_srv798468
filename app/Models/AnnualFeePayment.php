<?php

namespace App\Models;

use App\Enums\FeePaymentMethod;
use App\Enums\FeePaymentStatus;
use App\Models\Concerns\RecordsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Pagamento de anuidade de um ano (Estatuto, Art. 46, f; o Diretor Financeiro controla, Art. 50, d).
 * O associado envia o comprovante pela área dele (fica "aguardando conferência"); a tesouraria confirma,
 * recusa com motivo ou lança direto o que recebeu. Só o confirmado conta para a situação.
 */
class AnnualFeePayment extends Model
{
    use RecordsActivity;

    /** Comprovantes ficam fora de public/ (disco privado), como os documentos da filiação. */
    public const DISK = 'private';

    public const DIRECTORY = 'anuidades';

    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::deleted(function (AnnualFeePayment $payment): void {
            // Só apaga o que está na pasta das anuidades (o PDF de exemplo do desenvolvimento é compartilhado).
            if (filled($payment->receipt) && str_starts_with($payment->receipt, self::DIRECTORY.'/')) {
                Storage::disk(self::DISK)->delete($payment->receipt);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'amount' => 'decimal:2',
            'paid_on' => 'date',
            'method' => FeePaymentMethod::class,
            'status' => FeePaymentStatus::class,
            'sent_by_member' => 'boolean',
            'reviewed_at' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopeConfirmed(Builder $query): void
    {
        $query->where('status', FeePaymentStatus::Confirmado);
    }

    public function amountText(): string
    {
        return 'R$ '.number_format((float) $this->amount, 2, ',', '.');
    }

    public function confirm(?User $reviewer, ?string $note = null): void
    {
        $this->update(['status' => FeePaymentStatus::Confirmado, 'review_note' => $note, 'reviewed_by' => $reviewer?->id, 'reviewed_at' => now()]);
    }

    public function refuse(?User $reviewer, string $reason): void
    {
        $this->update(['status' => FeePaymentStatus::Recusado, 'review_note' => $reason, 'reviewed_by' => $reviewer?->id, 'reviewed_at' => now()]);
    }

    protected function activityAction(string $event, array $changes): string
    {
        return match (true) {
            $event === 'updated' && isset($changes['status']) && $this->status === FeePaymentStatus::Confirmado => 'annual_fee_payment.confirmed',
            $event === 'updated' && isset($changes['status']) && $this->status === FeePaymentStatus::Recusado => 'annual_fee_payment.refused',
            default => $this->activityKey().'.'.$event,
        };
    }

    public function activitySubjectLabel(): ?string
    {
        return trim(($this->member?->name ?? 'Associado').' · '.$this->year);
    }
}
