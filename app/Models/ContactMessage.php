<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use Illuminate\Database\Eloquent\Model;

/** Mensagem enviada pelo formulário de contato do site. */
class ContactMessage extends Model
{
    use RecordsActivity;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function activitySubjectLabel(): ?string
    {
        return trim(($this->subject ?: 'Mensagem').' · '.$this->name, ' ·');
    }
}
