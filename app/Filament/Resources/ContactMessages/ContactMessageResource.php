<?php

namespace App\Filament\Resources\ContactMessages;

use App\Models\ContactMessage;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

/** Mensagens do formulário "Fale conosco". */
class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo do site';

    protected static ?string $modelLabel = 'mensagem';

    protected static ?string $pluralModelLabel = 'mensagens do site';

    protected static ?string $slug = 'mensagens';

    protected static ?int $navigationSort = 6;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $count = ContactMessage::whereNull('read_at')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextEntry::make('name')->label('Nome'),
            TextEntry::make('created_at')->label('Recebida em')->dateTime('d/m/Y H:i'),
            TextEntry::make('email')->label('E-mail')->copyable(),
            TextEntry::make('phone')->label('Telefone')->placeholder('—')->copyable(),
            TextEntry::make('subject')->label('Assunto')->weight('semibold')->columnSpanFull(),
            TextEntry::make('message')->label('Mensagem')->columnSpanFull()->extraAttributes(['class' => 'whitespace-pre-line']),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                IconColumn::make('read_at')->label('')->boolean()
                    ->trueIcon(Heroicon::OutlinedEnvelopeOpen)->falseIcon(Heroicon::Envelope)
                    ->trueColor('gray')->falseColor('primary'),
                TextColumn::make('name')->label('Nome')->searchable()->weight(fn (ContactMessage $record) => $record->read_at ? null : 'bold'),
                TextColumn::make('subject')->label('Assunto')->searchable()->limit(60),
                TextColumn::make('created_at')->label('Recebida')->since()->sortable(),
            ])
            ->filters([
                TernaryFilter::make('read_at')->label('Lidas')->nullable()->trueLabel('Lidas')->falseLabel('Não lidas'),
            ])
            ->recordActions([
                // Abrir a mensagem marca como lida.
                ViewAction::make()
                    ->mountUsing(function (Schema $schema, ContactMessage $record) {
                        $record->read_at ?? $record->update(['read_at' => now()]);
                        $schema->fill($record->attributesToArray());
                    })
                    ->extraModalFooterActions(fn (ContactMessage $record) => [
                        Action::make('reply')->label('Responder por e-mail')->icon(Heroicon::OutlinedPaperAirplane)
                            ->url('mailto:'.$record->email.'?subject='.rawurlencode('Re: '.$record->subject)),
                    ]),
                DeleteAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageContactMessages::route('/')];
    }
}
