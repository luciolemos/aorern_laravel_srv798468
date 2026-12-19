<?php

namespace App\Filament\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Todos do painel consultam; só gerente e administrador criam, alteram e apagam
 * (associados, filiações, diretoria).
 */
trait ManagersWrite
{
    protected static function currentUserManages(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->managesMembers();
    }

    public static function canCreate(): bool
    {
        return static::currentUserManages();
    }

    public static function canEdit(Model $record): bool
    {
        return static::currentUserManages();
    }

    public static function canDelete(Model $record): bool
    {
        return static::currentUserManages();
    }

    public static function canDeleteAny(): bool
    {
        return static::currentUserManages();
    }
}
