<?php

namespace App\Filament\Resources\StatuteVersions;

use App\Filament\Concerns\AdminOnly;
use App\Models\AuditLog;
use App\Models\Document;
use App\Models\StatuteVersion;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use UnitEnum;

/**
 * Estatuto Social em texto, com versões. Só a administração edita. A versão publicada mais
 * recente aparece em /institucional/estatuto; rascunhos só na pré-visualização da equipe.
 */
class StatuteVersionResource extends Resource
{
    use AdminOnly;

    protected static ?string $model = StatuteVersion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static string|UnitEnum|null $navigationGroup = 'Administração';

    protected static ?string $navigationLabel = 'Estatuto';

    protected static ?string $modelLabel = 'versão do Estatuto';

    protected static ?string $pluralModelLabel = 'versões do Estatuto';

    protected static ?string $slug = 'estatuto';

    protected static ?int $navigationSort = 80;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('Versão')->columns(2)->schema([
                TextInput::make('title')->label('Nome da versão')->required()->maxLength(180)->columnSpanFull()
                    ->placeholder('Estatuto Social de 2015')
                    ->helperText('Aparece no topo da página. Numa reforma, use o ano da assembleia que a aprovou.'),
                DatePicker::make('approved_on')->label('Aprovado em')->helperText('Data da assembleia.'),
                DatePicker::make('registered_on')->label('Registrado em')->helperText('Data do registro em cartório.'),
                TextInput::make('registry')->label('Cartório e número do registro')->maxLength(255)->columnSpanFull(),
                Select::make('document_id')->label('PDF registrado')->columnSpanFull()
                    ->relationship('document', 'title')->searchable()->preload()->native(false)
                    ->getOptionLabelFromRecordUsing(fn (Document $record) => $record->title.' · '.$record->visibility->getLabel())
                    ->helperText('O original digitalizado, cadastrado em Memória → Documentos. Só aparece no site se o documento for público.'),
                Textarea::make('change_summary')->label('O que mudou')->rows(2)->maxLength(2000)->columnSpanFull()
                    ->helperText('Resumo da reforma (ou de onde veio o texto). Fica só aqui no painel.'),
            ]),
            Section::make('Texto')->schema([
                Textarea::make('body')->label('Texto do Estatuto')->required()->rows(30)->hiddenLabel()
                    ->extraInputAttributes(['class' => 'font-mono text-sm leading-relaxed', 'spellcheck' => 'true'])
                    ->helperText(new HtmlString(
                        'Um parágrafo por linha. <code>## CAPÍTULO I — Dos Objetivos</code> abre um capítulo; '
                        .'uma linha que começa com <code>**Art. 4º**</code> abre um artigo (e ganha endereço próprio, como #art-4); '
                        .'<code># TÍTULO</code> abre uma parte; <code>---</code> separa o fecho (data e assinaturas). '
                        .'Para começar uma linha com traço, escreva <code>\\-</code>.'
                    )),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->paginated(false)
            ->columns([
                TextColumn::make('title')->label('Versão')->weight('medium')->wrap()
                    ->description(fn (StatuteVersion $record) => $record->change_summary ? str($record->change_summary)->limit(110)->toString() : null),
                TextColumn::make('situation')->label('Situação')->badge()
                    ->state(fn (StatuteVersion $record) => match (true) {
                        $record->isDraft() => 'Rascunho',
                        $record->isCurrent() => 'Em vigor no site',
                        default => 'Anterior',
                    })
                    ->color(fn (string $state) => match ($state) {
                        'Em vigor no site' => 'success',
                        'Rascunho' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('approved_on')->label('Aprovado')->date('d/m/Y')->placeholder('—'),
                TextColumn::make('registered_on')->label('Registrado')->date('d/m/Y')->placeholder('—'),
                TextColumn::make('updated_at')->label('Alterado')->since()->color('gray'),
            ])
            ->recordActions([
                Action::make('preview')->label('Ver')->icon(Heroicon::OutlinedEye)->color('gray')
                    ->url(fn (StatuteVersion $record) => $record->isCurrent() ? route('institutional.statute') : route('institutional.statute', ['versao' => $record->id]))
                    ->openUrlInNewTab(),
                static::publishAction(),
                EditAction::make(),
                DeleteAction::make()->visible(fn (StatuteVersion $record) => ! $record->isCurrent()),
            ]);
    }

    /** Publica a versão: ela passa a valer no site e a anterior fica guardada. */
    public static function publishAction(): Action
    {
        return Action::make('publish')->label('Publicar')->icon(Heroicon::OutlinedCheckBadge)->color('success')
            ->visible(fn (StatuteVersion $record) => ! $record->isCurrent())
            ->requiresConfirmation()
            ->modalHeading('Publicar esta versão do Estatuto?')
            ->modalDescription('Ela passa a aparecer no site no lugar da atual, que fica guardada aqui como anterior. Confira o texto com o documento registrado antes.')
            ->modalSubmitActionLabel('Publicar')
            ->action(function (StatuteVersion $record): void {
                $record->published_at = now();
                $record->saveQuietly();
                AuditLog::record('statute_version.published', $record);
                Notification::make()->title('Versão publicada no site')->success()->send();
            });
    }

    /** Nova versão a partir desta (para uma reforma): copia o texto como rascunho. */
    public static function duplicateAction(): Action
    {
        return Action::make('duplicate')->label('Nova versão a partir desta')->icon(Heroicon::OutlinedDocumentDuplicate)->color('gray')
            ->requiresConfirmation()
            ->modalHeading('Criar uma nova versão?')
            ->modalDescription('O texto é copiado como rascunho, para lançar a reforma aprovada. A versão atual continua no site até a nova ser publicada.')
            ->modalSubmitActionLabel('Criar rascunho')
            ->action(function (StatuteVersion $record) {
                $copy = $record->replicate(['published_at', 'approved_on', 'registered_on', 'registry', 'document_id', 'change_summary']);
                $copy->title = $record->title.' (reforma)';
                $copy->save();

                return redirect(static::getUrl('edit', ['record' => $copy]));
            });
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStatuteVersions::route('/'),
            'create' => Pages\CreateStatuteVersion::route('/criar'),
            'edit' => Pages\EditStatuteVersion::route('/{record}/editar'),
        ];
    }
}
