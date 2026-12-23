<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/**
 * Categoria do sócio (o antigo "status associativo").
 *
 * Pelo estatuto (Art. 8) as categorias são fundador, efetivo, honorário, benemérito e aluno. Efetivo só
 * "sobe" (honorário, fundador, benemérito); aluno só vira efetivo; as demais são definitivas.
 *
 * Provisório e Veterano não existem no estatuto e saíram da escolha (decisão da Diretoria, 23/12/2026).
 * Ficam aqui só para ler cadastros antigos: ao editar um deles, a equipe escolhe uma categoria do estatuto.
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

    /** @return list<self> categorias do estatuto (Art. 8), as únicas que podem ser escolhidas */
    public static function statutory(): array
    {
        return [self::Efetivo, self::Fundador, self::Honorario, self::Benemerito, self::Aluno];
    }

    /** Categoria antiga, fora do estatuto: só existe em cadastros anteriores. */
    public function isLegacy(): bool
    {
        return ! in_array($this, self::statutory(), true);
    }

    /** @return array<string, string> opções de categoria para um cadastro novo ou um pedido aprovado */
    public static function statutoryOptions(): array
    {
        return collect(self::statutory())->mapWithKeys(fn (self $c) => [$c->value => $c->getLabel()])->all();
    }

    /** @return list<self> */
    public function allowedNext(): array
    {
        return match ($this) {
            self::Provisorio, self::Veterano => self::statutory(),
            self::Efetivo => [self::Efetivo, self::Honorario, self::Fundador, self::Benemerito],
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

    /**
     * Anuidade pelo estatuto: facultativa para fundadores e honorários (Art. 9), isenta para alunos até a
     * declaração de Aspirante (Art. 10) e obrigatória para os demais (efetivos e beneméritos, Art. 11).
     * Cadastros antigos como Provisório ou Veterano seguem a regra dos efetivos até a troca de categoria.
     */
    public function annualFee(): AnnualFee
    {
        return match ($this) {
            self::Fundador, self::Honorario => AnnualFee::Facultativa,
            self::Aluno => AnnualFee::Isenta,
            default => AnnualFee::Obrigatoria,
        };
    }

    /**
     * Categorias com direito a voto (Art. 23, § 2º, b: fundadores e efetivos; o benemérito é fundador ou
     * efetivo com título, Art. 8, d). Votar também exige estar em dia com a anuidade (Art. 11 e 55, § 3º),
     * o que o controle financeiro vai conferir.
     */
    public function canVote(): bool
    {
        return in_array($this, [self::Fundador, self::Efetivo, self::Benemerito], true);
    }
}
