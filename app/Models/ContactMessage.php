<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Mensagem enviada pelo formulário de contato do site. */
class ContactMessage extends Model
{
    use RecordsActivity;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime', 'replied_at' => 'datetime'];
    }

    /** Quem enviou a última resposta pelo painel. */
    public function repliedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'replied_by');
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    protected function activityAction(string $event, array $changes): string
    {
        return $event === 'updated' && array_key_exists('replied_at', $changes)
            ? 'contact_message.replied'
            : 'contact_message.'.$event;
    }

    public function activitySubjectLabel(): ?string
    {
        return trim(($this->subject ?: 'Mensagem').' · '.$this->name, ' ·');
    }
}
