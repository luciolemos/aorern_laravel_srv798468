<?php

namespace App\Filament\Resources\MembershipApplications\Actions;

use App\Enums\ApplicationStatus;
use App\Enums\MemberCategory;
use App\Models\MembershipApplication;
use App\Models\User;
use App\Services\MembershipWorkflow;
use DomainException;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;

/**
 * Decisões da secretaria sobre um pedido em aberto. Cada uma manda e-mail ao solicitante.
 */
class ReviewApplicationActions
{
    /** @return list<Action> */
    public static function all(): array
    {
        return [static::approve(), static::complement(), static::reject()];
    }

    public static function approve(): Action
    {
        return Action::make('approve')
            ->label('Aprovar')
            ->icon(Heroicon::OutlinedCheckCircle)
            ->color('success')
            ->visible(fn (MembershipApplication $record) => static::canReview($record))
            ->modalHeading('Aprovar filiação')
            ->modalDescription('Cria o cadastro de associado e a conta de acesso à área do associado (com a senha que ele escolheu). O acesso ao painel não é concedido aqui.')
            ->fillForm(['category' => MemberCategory::Efetivo->value])
            ->schema([
                Select::make('category')->label('Categoria de sócio')
                    ->options(MemberCategory::statutoryOptions())
                    ->required()
                    ->native(false),
                Textarea::make('note')->label('Mensagem ao associado (opcional)')
                    ->helperText('Vai no e-mail de boas-vindas.')
                    ->rows(3)->maxLength(2000),
            ])
            ->action(fn (MembershipApplication $record, array $data) => static::run(
                fn () => app(MembershipWorkflow::class)->approve($record, ($data['category'] instanceof MemberCategory ? $data['category'] : MemberCategory::from($data['category'])), $data['note'] ?? null, static::user()),
                'Filiação aprovada',
            ));
    }

    public static function complement(): Action
    {
        return Action::make('complement')
            ->label('Pedir complementação')
            ->icon(Heroicon::OutlinedDocumentPlus)
            ->color('info')
            ->visible(fn (MembershipApplication $record) => static::canReview($record))
            ->modalHeading('Pedir complementação')
            ->modalDescription('O solicitante recebe a sua mensagem por e-mail e responde pela página "Acompanhar filiação" do site.')
            ->schema([
                Textarea::make('note')->label('O que falta')->required()
                    ->placeholder('Ex.: envie o Certificado de Declaração de Aspirante a Oficial ou o diploma do NPOR (o CAM não comprova o curso).')
                    ->rows(4)->maxLength(2000),
            ])
            ->action(fn (MembershipApplication $record, array $data) => static::run(
                fn () => app(MembershipWorkflow::class)->requestComplement($record, $data['note'], static::user()),
                'Complementação solicitada',
            ));
    }

    public static function reject(): Action
    {
        return Action::make('reject')
            ->label('Rejeitar')
            ->icon(Heroicon::OutlinedXCircle)
            ->color('danger')
            ->visible(fn (MembershipApplication $record) => static::canReview($record))
            ->modalHeading('Rejeitar filiação')
            ->modalDescription('Encerra o pedido. O solicitante é avisado por e-mail.')
            ->schema([
                Textarea::make('note')->label('Motivo (vai no e-mail)')->rows(3)->maxLength(2000),
            ])
            ->requiresConfirmation()
            ->action(fn (MembershipApplication $record, array $data) => static::run(
                fn () => app(MembershipWorkflow::class)->reject($record, $data['note'] ?? null, static::user()),
                'Filiação rejeitada',
            ));
    }

    private static function canReview(MembershipApplication $record): bool
    {
        return $record->status->isOpen() && (static::user()?->managesMembers() ?? false);
    }

    private static function user(): ?User
    {
        $user = auth()->user();

        return $user instanceof User ? $user : null;
    }

    private static function run(callable $callback, string $success): void
    {
        try {
            $callback();
        } catch (DomainException $e) {
            Notification::make()->title('Não foi possível concluir')->body($e->getMessage())->danger()->send();

            return;
        }

        Notification::make()->title($success)->success()->send();
    }
}
