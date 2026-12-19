<?php

namespace App\Filament\Resources\Members\RelationManagers;

use App\Enums\DigitalCardStatus;
use App\Enums\MemberStatus;
use App\Models\DigitalCard;
use App\Models\Member;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/**
 * Carteirinhas do associado. Emitir uma nova revoga a anterior; o associado vê a válida
 * na área do associado, e o QR code abre a validação pública.
 */
class DigitalCardsRelationManager extends RelationManager
{
    protected static string $relationship = 'digitalCards';

    protected static ?string $title = 'Carteirinhas digitais';

    protected static ?string $modelLabel = 'carteirinha';

    public function isReadOnly(): bool
    {
        return false;
    }

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        $manages = fn () => auth()->user() instanceof User && auth()->user()->managesMembers();

        return $table
            ->defaultSort('issued_at', 'desc')
            ->columns([
                TextColumn::make('code')->label('Nº da carteirinha')->copyable()->weight('medium')->sortable(query: fn ($query, string $direction) => $query->orderBy('number', $direction)),
                TextColumn::make('status')->label('Situação')->badge()
                    ->state(fn (DigitalCard $record) => $record->effectiveStatus()),
                TextColumn::make('issued_at')->label('Emitida em')->dateTime('d/m/Y H:i'),
                TextColumn::make('valid_until')->label('Validade')->date('d/m/Y')->placeholder('Sem validade'),
                TextColumn::make('revoke_reason')->label('Motivo da revogação')->placeholder('—')->wrap(),
            ])
            ->headerActions([
                Action::make('issue')
                    ->label('Emitir carteirinha')
                    ->icon(Heroicon::OutlinedIdentification)
                    ->visible($manages)
                    ->disabled(fn () => $this->getOwnerRecord()->status !== MemberStatus::Ativo)
                    ->tooltip(fn () => $this->getOwnerRecord()->status !== MemberStatus::Ativo ? 'Só para associados ativos.' : null)
                    ->modalDescription('Grava os dados atuais (nome, foto, categoria, matrícula). Uma carteirinha válida anterior é revogada.')
                    ->fillForm(['valid_until' => now()->addYears(2)->endOfYear()->toDateString()])
                    ->schema([
                        DatePicker::make('valid_until')->label('Validade')->required()->after('today'),
                    ])
                    ->action(function (array $data) {
                        /** @var Member $member */
                        $member = $this->getOwnerRecord();
                        DigitalCard::issueFor($member, \Illuminate\Support\Carbon::parse($data['valid_until']));
                        Notification::make()->title('Carteirinha emitida')->success()->send();
                    }),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('Abrir validação')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (DigitalCard $record) => $record->validationUrl(), shouldOpenInNewTab: true),
                Action::make('revoke')
                    ->label('Revogar')
                    ->icon(Heroicon::OutlinedNoSymbol)
                    ->color('danger')
                    ->visible(fn (DigitalCard $record) => $manages() && $record->status === DigitalCardStatus::Ativa)
                    ->schema([
                        TextInput::make('reason')->label('Motivo')->required()->maxLength(255),
                    ])
                    ->action(fn (DigitalCard $record, array $data) => $record->revoke($data['reason'])),
            ]);
    }
}
