<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasLabel;

/**
 * Perfil de acesso. Associado aprovado entra como "associado" (só a área do associado no site);
 * o acesso ao painel é decisão separada da diretoria (ou vem do cargo na diretoria).
 */
enum UserRole: string implements HasColor, HasDescription, HasLabel
{
    case Admin = 'admin';
    case Gerente = 'gerente';
    case Operador = 'operador';
    case Associado = 'associado';

    public function getLabel(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Gerente => 'Gerente',
            self::Operador => 'Operador',
            self::Associado => 'Associado',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::Admin => 'Acesso total, inclusive usuários e perfis.',
            self::Gerente => 'Conteúdo, associados, filiações, anuidades e diretoria.',
            self::Operador => 'Conteúdo do site; consulta associados, filiações e anuidades.',
            self::Associado => 'Sem painel: só a área do associado no site.',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Admin => 'danger',
            self::Gerente => 'warning',
            self::Operador => 'info',
            self::Associado => 'gray',
        };
    }

    public function canAccessPanel(): bool
    {
        return $this !== self::Associado;
    }

    /** Gerente e admin administram associados, filiações e diretoria. */
    public function managesMembers(): bool
    {
        return in_array($this, [self::Admin, self::Gerente], true);
    }

    /**
     * Perfis que um cargo da diretoria pode conceder (o maior vale).
     *
     * @return list<self>
     */
    public static function boardGrantable(): array
    {
        return [self::Operador, self::Gerente];
    }
}
