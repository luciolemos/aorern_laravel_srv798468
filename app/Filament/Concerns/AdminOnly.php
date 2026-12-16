<?php

namespace App\Filament\Concerns;

use App\Models\User;

/** Recurso visível só para administradores (usuários e perfis). */
trait AdminOnly
{
    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isAdmin();
    }
}
