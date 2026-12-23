<?php

namespace App\Services;

use App\Enums\FeePaymentStatus;
use App\Mail\AnnualFeeUpdate;
use App\Models\AnnualFeePayment;
use App\Models\Member;
use App\Models\User;
use App\Support\PanelNotifier;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

/**
 * Anuidade: o associado envia o comprovante (aguardando conferência), a tesouraria confirma ou recusa
 * com motivo. Os e-mails nunca interrompem a ação: uma falha só vai para o log.
 */
class AnnualFeeWorkflow
{
    /** @param  array{year: int, amount: numeric-string|float, paid_on: string, method: string, notes?: ?string}  $data */
    public function submit(Member $member, array $data, UploadedFile $receipt): AnnualFeePayment
    {
        $name = 'anuidade-'.$data['year'].'-'.Str::random(8).'.'.strtolower($receipt->getClientOriginalExtension() ?: $receipt->extension());
        $path = $receipt->storeAs(AnnualFeePayment::DIRECTORY.'/'.$member->id, $name, AnnualFeePayment::DISK);

        $payment = $member->annualFeePayments()->create([
            'year' => $data['year'],
            'amount' => $data['amount'],
            'paid_on' => $data['paid_on'],
            'method' => $data['method'],
            'notes' => $data['notes'] ?? null,
            'receipt' => $path,
            'status' => FeePaymentStatus::Pendente,
            'sent_by_member' => true,
        ]);

        PanelNotifier::feePaymentSent($payment);
        $this->mailSecretary($payment);

        return $payment;
    }

    public function confirm(AnnualFeePayment $payment, ?User $reviewer, ?string $note = null): void
    {
        $payment->confirm($reviewer, $note);
        $this->mailMember($payment, 'confirmed');
    }

    public function refuse(AnnualFeePayment $payment, ?User $reviewer, string $reason): void
    {
        $payment->refuse($reviewer, $reason);
        $this->mailMember($payment, 'refused');
    }

    /** Já existe pagamento confirmado deste associado para o ano (fora o próprio registro)? */
    public static function alreadyPaid(int $memberId, int $year, ?int $ignoreId = null): bool
    {
        return AnnualFeePayment::query()->confirmed()
            ->where('member_id', $memberId)->where('year', $year)
            ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists();
    }

    private function mailMember(AnnualFeePayment $payment, string $type): void
    {
        $member = $payment->member;
        $to = $member?->user?->email ?? $member?->email;

        if (blank($to)) {
            return;
        }

        try {
            Mail::to($to, $member->name)->send(new AnnualFeeUpdate($payment, $type));
        } catch (Throwable $e) {
            Log::warning("Anuidade #{$payment->id}: e-mail \"{$type}\" não enviado: {$e->getMessage()}");
        }
    }

    private function mailSecretary(AnnualFeePayment $payment): void
    {
        $to = config('site.membership_email');

        if (blank($to)) {
            return;
        }

        try {
            Mail::to($to)->send(new AnnualFeeUpdate($payment, 'sent'));
        } catch (Throwable $e) {
            Log::warning("Anuidade #{$payment->id}: aviso à secretaria não enviado: {$e->getMessage()}");
        }
    }
}
