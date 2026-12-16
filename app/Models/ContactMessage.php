<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Mensagem enviada pelo formulário de contato do site. */
class ContactMessage extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }
}
