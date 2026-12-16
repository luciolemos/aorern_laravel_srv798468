<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/**
 * Categoria do sócio (o antigo "status associativo").
 *
 * Provisório pode ir para qualquer categoria; efetivo só "sobe" (honorário, fundador,
 * benemérito, veterano); aluno só vira efetivo; as demais são definitivas.
 */
enum MemberCategory: string implements HasColor, HasLabel
{
    case Provisorio = 'provisorio';
    case Efetivo = 'efetivo';
    case Honorario = 'honorario';
    case Fundador = 'fundador';
    case Benemerito = 'benemerito';
    case Veterano = 'veterano';
    case Aluno = 'aluno';

    public function getLabel(): string
    {
        return match ($this) {
            self::Provisorio => 'Sócio Provisório',
            self::Efetivo => 'Sócio Efetivo',
            self::Honorario => 'Sócio Honorário',
            self::Fundador => 'Sócio Fundador',
            self::Benemerito => 'Sócio Benemérito',
            self::Veterano => 'Sócio Veterano',
            self::Aluno => 'Sócio Aluno',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Provisorio => 'gray',
            self::Efetivo => 'success',
            self::Aluno => 'info',
            default => 'warning',
        };
    }

    /** @return list<self> */
    public function allowedNext(): array
    {
        return match ($this) {
            self::Provisorio => self::cases(),
            self::Efetivo => [self::Efetivo, self::Honorario, self::Fundador, self::Benemerito, self::Veterano],
            self::Aluno => [self::Aluno, self::Efetivo],
            default => [$this],
        };
    }

    public function canBecome(self $next): bool
    {
        return in_array($next, $this->allowedNext(), true);
    }

    /** @return array<string, string> opções para um select a partir desta categoria */
    public function nextOptions(): array
    {
        return collect($this->allowedNext())->mapWithKeys(fn (self $c) => [$c->value => $c->getLabel()])->all();
    }
}
