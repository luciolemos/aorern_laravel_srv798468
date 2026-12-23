<?php

namespace App\Mail;

use App\Models\Member;
use Carbon\CarbonInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Lembrete de anuidade a vencer (30 e 7 dias antes), enviado pelo comando anuidade:lembretes. */
class AnnualFeeReminder extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Member $member, public int $year, public CarbonInterface $due) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Anuidade {$this->year}: vence em {$this->due->format('d/m/Y')} · AORE/RN");
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.annual-fee-reminder');
    }
}
