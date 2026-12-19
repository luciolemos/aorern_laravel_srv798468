<?php

namespace App\Filament\Resources\GalleryAlbums\RelationManagers;

use App\Filament\Concerns\UploadsImages;
use App\Models\GalleryPhoto;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class PhotosRelationManager extends RelationManager
{
    use UploadsImages;

    protected static string $relationship = 'photos';

    protected static ?string $title = 'Fotos';

    protected static ?string $modelLabel = 'foto';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            static::imageUpload('image', 'Foto', 'galeria')->required(),
            Textarea::make('caption')->label('Legenda')->rows(4)->maxLength(1000)->autosize()
                ->helperText('Até 1.000 caracteres. Use Enter para separar o contexto da lista de nomes (ex.: "Da esquerda para a direita: …").'),
            Toggle::make('is_published')->label('Publicada')->default(true),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->contentGrid(['md' => 3, 'xl' => 4])
            ->columns([
                ImageColumn::make('image')->label('')->disk('site')->imageHeight(150)->imageWidth('100%')
                    ->extraImgAttributes(['class' => 'object-cover rounded-lg w-full']),
                TextColumn::make('caption')->label('Legenda')->placeholder('Sem legenda')->color('gray')->lineClamp(3)->wrap(),
                ToggleColumn::make('is_published')->label('Publicada'),
            ])
            ->headerActions([
                Action::make('upload')
                    ->label('Enviar fotos')
                    ->icon(Heroicon::OutlinedArrowUpTray)
                    ->schema([
                        static::imageUpload('images', 'Fotos', 'galeria')->multiple()->maxFiles(40)->required()
                            ->helperText('Até 40 de uma vez, 4 MB cada. Viram WebP otimizado ao salvar.'),
                    ])
                    ->action(function (array $data) {
                        $sort = (int) $this->getOwnerRecord()->photos()->max('sort');

                        foreach ($data['images'] as $path) {
                            $this->getOwnerRecord()->photos()->create(['image' => $path, 'sort' => ++$sort]);
                        }

                        Notification::make()->title(count($data['images']).' foto(s) adicionada(s)')->success()->send();
                    }),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
