<?php

namespace App\Filament\Resources\ContactMessages;

use App\Mail\ContactReply;
use App\Models\ContactMessage;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;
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
            // nl2br em vez de whitespace-pre-line: o espaço do HTML em volta do texto virava uma linha em branco no começo.
            TextEntry::make('message')->label('Mensagem')->columnSpanFull()->html()->formatStateUsing(fn (?string $state) => nl2br(e(trim((string) $state)))),
            TextEntry::make('replied_at')->label('Respondida')->columnSpanFull()
                ->visible(fn (?ContactMessage $record) => $record?->replied_at !== null)
                ->formatStateUsing(fn (ContactMessage $record) => $record->replied_at->format('d/m/Y \à\s H:i')
                    .($record->repliedBy ? ', por '.$record->repliedBy->name : '')),
            TextEntry::make('reply_body')->label('Resposta enviada')->columnSpanFull()
                ->visible(fn (?ContactMessage $record) => filled($record?->reply_body))
                ->html()->formatStateUsing(fn (?string $state) => nl2br(e(trim((string) $state)))),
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
                TextColumn::make('replied_at')->label('Resposta')->badge()->color('success')
                    ->formatStateUsing(fn () => 'Respondida')->placeholder('—')
                    ->tooltip(fn (ContactMessage $record) => $record->replied_at?->format('d/m/Y H:i')),
                TextColumn::make('created_at')->label('Recebida')->since()->sortable(),
            ])
            ->filters([
                TernaryFilter::make('read_at')->label('Lidas')->nullable()->trueLabel('Lidas')->falseLabel('Não lidas'),
                TernaryFilter::make('replied_at')->label('Respondidas')->nullable()->trueLabel('Respondidas')->falseLabel('Sem resposta'),
            ])
            ->recordActions([
                // Abrir a mensagem marca como lida.
                ViewAction::make()
                    ->mountUsing(function (Schema $schema, ContactMessage $record) {
                        $record->read_at ?? $record->update(['read_at' => now()]);
                        $schema->fill($record->attributesToArray());
                    })
                    ->extraModalFooterActions(fn (ContactMessage $record) => [self::replyAction($record)]),
                DeleteAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    /**
     * Resposta escrita no painel e enviada pelo e-mail do site (o mesmo dos avisos de filiação).
     * Funciona em qualquer computador, sem depender de programa de e-mail instalado.
     */
    public static function replyAction(ContactMessage $record): Action
    {
        return Action::make('reply')
            ->label($record->replied_at ? 'Responder de novo' : 'Responder por e-mail')
            ->icon(Heroicon::OutlinedPaperAirplane)
            ->modalHeading('Responder a '.$record->name)
            ->modalDescription('Para '.$record->email.'. Sai pelo e-mail do site ('.config('mail.from.address').'), com a mensagem original citada embaixo.')
            ->modalSubmitActionLabel('Enviar resposta')
            ->fillForm(fn () => [
                'subject' => str_starts_with(mb_strtolower($record->subject), 're:') ? $record->subject : 'Re: '.$record->subject,
                'body' => 'Olá, '.strtok(trim($record->name), ' ').".\n\n\n\nAtenciosamente,\n".Auth::user()?->name."\nAORE/RN",
            ])
            ->schema([
                TextInput::make('subject')->label('Assunto')->required()->maxLength(200),
                Textarea::make('body')->label('Resposta')->required()->rows(12)->maxLength(5000)->autosize(),
            ])
            ->action(function (array $data, Action $action) use ($record): void {
                try {
                    Mail::to($record->email, $record->name)->send(new ContactReply($record, $data['subject'], $data['body']));
                } catch (Throwable $exception) {
                    Log::error('Resposta à mensagem do site não enviada', ['contact_message' => $record->id, 'error' => $exception->getMessage()]);
                    Notification::make()->danger()->title('A resposta não foi enviada')
                        ->body('O servidor de e-mail recusou o envio. Tente de novo em alguns minutos; o texto não foi perdido.')
                        ->send();
                    $action->halt();
                }

                $record->update([
                    'reply_body' => $data['body'],
                    'replied_at' => now(),
                    'replied_by' => Auth::id(),
                    'read_at' => $record->read_at ?? now(),
                ]);

                Notification::make()->success()->title('Resposta enviada para '.$record->email)->send();
            });
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageContactMessages::route('/')];
    }
}
