<?php

namespace App\Filament\Resources\Songs;

use App\Enums\SongGroup;
use App\Models\Song;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use UnitEnum;

/**
 * Hinos e canções (página /hinos-e-cancoes do site): letra, autores, áudio e fonte. A letra é texto simples,
 * com estrofes separadas por linha em branco e títulos entre colchetes (Song::stanzas).
 */
class SongResource extends Resource
{
    protected static ?string $model = Song::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMusicalNote;

    protected static string|UnitEnum|null $navigationGroup = 'Memória';

    protected static ?string $navigationLabel = 'Hinos e canções';

    protected static ?string $modelLabel = 'hino ou canção';

    protected static ?string $pluralModelLabel = 'hinos e canções';

    protected static ?string $slug = 'hinos-e-cancoes';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextInput::make('title')->label('Título')->required()->maxLength(150)->placeholder('Ex.: Canção da Infantaria'),
                Select::make('group')->label('Grupo')->options(SongGroup::class)->required()->default(SongGroup::Military->value)
                    ->helperText('Onde a canção aparece na página Hinos e canções.'),
                TextInput::make('lyrics_by')->label('Letra de')->maxLength(200),
                TextInput::make('music_by')->label('Música de')->maxLength(200),
                Textarea::make('description')->label('Sobre a canção')->rows(3)->maxLength(3000)->columnSpanFull()
                    ->helperText('Opcional: um pouco da história. Aparece acima da letra. Linha em branco separa parágrafos.'),
            ]),
            Section::make('Letra')->schema([
                Textarea::make('lyrics')->label('Letra')->hiddenLabel()->required()->rows(22)->maxLength(20000)
                    ->extraInputAttributes(['class' => 'font-mono text-sm'])
                    ->placeholder("[Parte I]\nPrimeiro verso\nSegundo verso\n\n[Estribilho]\nVerso do estribilho\n\nPróxima estrofe")
                    ->helperText('Copie da fonte oficial, sem mudar nada. Uma linha em branco separa as estrofes. Para dar título a uma estrofe, comece com ele entre colchetes, como [Parte II]. Estrofe com título [Estribilho] ou [Refrão] aparece destacada. Indicações de canto entre parênteses saem em itálico.'),
                TextInput::make('source')->label('Fonte da letra')->maxLength(500)
                    ->placeholder('Endereço da página oficial ou a publicação de onde a letra foi copiada')
                    ->helperText('Aparece embaixo da letra. Prefira fontes oficiais (lei, Planalto, Exército).'),
            ]),
            Section::make('Áudio')->columns(2)->schema([
                FileUpload::make('audio')->label('Arquivo de áudio (MP3)')->columnSpanFull()
                    ->disk('site')->directory('uploads/hinos')->visibility('public')
                    ->acceptedFileTypes(['audio/mpeg', 'audio/mp3'])->maxSize(12288)
                    ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => Str::limit(Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)), 80, '')
                        .'-'.Str::lower(Str::random(6)).'.mp3')
                    ->helperText('Até 12 MB. Só envie gravações que a AORE/RN pode usar: próprias, de domínio público ou com autorização de quem gravou.'),
                TextInput::make('audio_credit')->label('Crédito da gravação')->maxLength(300)->placeholder('Ex.: Banda de Música do 16º BI Mtz, com autorização'),
                TextInput::make('video_url')->label('Link de vídeo')->url()->maxLength(255)->placeholder('https://www.youtube.com/...')
                    ->helperText('Opcional: gravação em canal oficial. Abre fora do site.'),
            ]),
            Section::make()->columns(2)->schema([
                TextInput::make('sort')->label('Ordem')->numeric()->minValue(0)->maxValue(999)->default(0)
                    ->helperText('Menor primeiro, dentro do grupo.'),
                Toggle::make('is_published')->label('Publicada no site')->default(true)->inline(false),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort(fn ($query) => $query->orderByRaw("case `group` when 'nacional' then 1 when 'militar' then 2 else 3 end")->orderBy('sort')->orderBy('title'))
            ->columns([
                TextColumn::make('title')->label('Título')->searchable()->weight('bold')
                    ->description(fn (Song $record) => $record->credits() ?: null),
                TextColumn::make('group')->label('Grupo')->badge(),
                IconColumn::make('audio')->label('Áudio')->boolean()->state(fn (Song $record) => filled($record->audio)),
                TextColumn::make('sort')->label('Ordem')->sortable(),
                ToggleColumn::make('is_published')->label('No site'),
            ])
            ->filters([SelectFilter::make('group')->label('Grupo')->options(SongGroup::class)])
            ->recordActions([
                Action::make('site')->label('Ver no site')->icon(Heroicon::OutlinedArrowTopRightOnSquare)->color('gray')
                    ->url(fn (Song $record) => route('institutional.songs.show', $record), shouldOpenInNewTab: true)
                    ->visible(fn (Song $record) => $record->is_published),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSongs::route('/'),
            'create' => Pages\CreateSong::route('/nova'),
            'edit' => Pages\EditSong::route('/{record}'),
        ];
    }
}
