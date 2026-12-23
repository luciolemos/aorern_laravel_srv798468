<?php

namespace App\Support;

use App\Enums\FeePaymentStatus;
use App\Enums\FeeStanding;
use App\Enums\MemberStatus;
use App\Models\Member;
use App\Models\User;

/**
 * Menu lateral do painel do associado: grupos de páginas e os avisos ao lado delas. Associado licenciado,
 * desligado ou falecido (e conta sem cadastro) vê só o que é dele; as páginas "entre associados" e da
 * associação são de associados ativos.
 */
final class MemberNav
{
    /**
     * @return list<array{label: ?string, items: list<array{key: string, label: string, route: string, icon: string, alert: ?string}>}>
     */
    public static function groups(User $user): array
    {
        $member = $user->member;
        $active = $member?->status === MemberStatus::Ativo;

        $item = fn (string $key, string $label, string $route, string $icon, ?string $alert = null) => compact('key', 'label', 'route', 'icon', 'alert');

        $groups = [
            ['label' => null, 'items' => [$item('home', 'Início', 'member.area', 'heroicon-o-home')]],
        ];

        if ($member) {
            $groups[] = ['label' => 'Meu cadastro', 'items' => array_values(array_filter([
                $item('profile', 'Meus dados', 'member.profile', 'heroicon-o-identification'),
                $item('card', 'Carteirinha', 'member.card', 'heroicon-o-credit-card', self::cardAlert($member)),
                ($active || $member->annualFeePayments->isNotEmpty())
                    ? $item('fee', 'Anuidade', 'member.fee', 'heroicon-o-banknotes', self::feeAlert($member)) : null,
            ]))];
        }

        if ($active) {
            $groups[] = ['label' => 'Associação', 'items' => [
                $item('accounts', 'Prestação de contas', 'member.accounts', 'heroicon-o-chart-bar'),
                $item('documents', 'Documentos', 'member.documents', 'heroicon-o-document-text'),
            ]];
            $groups[] = ['label' => 'Entre associados', 'items' => [
                $item('roster', 'Carômetro', 'member.roster', 'heroicon-o-user-group'),
                $item('classmates', 'Turma e aniversários', 'member.classmates', 'heroicon-o-cake'),
            ]];
        }

        $groups[] = ['label' => 'Conta', 'items' => [$item('account', $member ? 'Senha e privacidade' : 'Senha', 'member.account', 'heroicon-o-lock-closed')]];

        return $groups;
    }

    /** Aviso ao lado de "Anuidade": vencida, comprovante recusado ou aguardando conferência. */
    public static function feeAlert(Member $member): ?string
    {
        $payments = $member->annualFeePayments;
        $latest = $payments->sortByDesc('id')->first();
        $standing = $member->feeSituation()?->standing;

        return match (true) {
            in_array($standing, [FeeStanding::Suspenso, FeeStanding::Afastado], true) => 'Em atraso',
            $latest?->status === FeePaymentStatus::Recusado => 'Recusado',
            $payments->contains('status', FeePaymentStatus::Pendente) => 'Em conferência',
            default => null,
        };
    }

    public static function cardAlert(Member $member): ?string
    {
        $card = $member->activeCard;

        return match (true) {
            ! $card => null,
            $card->valid_until?->endOfDay()->isPast() => 'Vencida',
            ! $member->isInGoodStanding() => 'Suspensa',
            $card->valid_until && today()->diffInDays($card->valid_until, false) <= 60 => 'Vence logo',
            default => null,
        };
    }
}
