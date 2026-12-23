<?php

namespace App\Mail;

use App\Models\AnnualFeePayment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Anuidade. Para o associado: confirmed, refused. Para a tesouraria/secretaria: sent (comprovante novo). */
class AnnualFeeUpdate extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public AnnualFeePayment $payment, public string $type) {}

    public function envelope(): Envelope
    {
        $subject = match ($this->type) {
            'confirmed' => "Anuidade {$this->payment->year} confirmada",
            'refused' => "Comprovante da anuidade {$this->payment->year}",
            'sent' => "Comprovante de anuidade: {$this->payment->member?->name}",
        };

        return new Envelope(subject: $subject.' · AORE/RN');
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.annual-fee-update');
    }
}
