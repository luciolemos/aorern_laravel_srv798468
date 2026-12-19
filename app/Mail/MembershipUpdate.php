<?php

namespace App\Mail;

use App\Models\MembershipApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * E-mails da filiação. Para o solicitante: received, complement, approved, rejected.
 * Para a secretaria (forSecretary): new, complemented.
 */
class MembershipUpdate extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public MembershipApplication $application,
        public string $type,
        public bool $forSecretary = false,
    ) {}

    public function envelope(): Envelope
    {
        $subject = match ($this->type) {
            'received' => 'Recebemos sua solicitação de filiação',
            'complement' => 'Sua filiação precisa de complementação',
            'approved' => 'Filiação aprovada: bem-vindo à AORE/RN',
            'rejected' => 'Sua solicitação de filiação',
            'new' => 'Nova solicitação de filiação: '.$this->application->name,
            'complemented' => 'Filiação complementada: '.$this->application->name,
        };

        return new Envelope(subject: $subject.' · AORE/RN');
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.membership-update');
    }
}
