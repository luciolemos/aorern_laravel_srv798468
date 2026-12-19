<?php

namespace App\Filament\Resources\Posts;

use App\Enums\PostStatus;
use App\Filament\Concerns\UploadsImages;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use UnitEnum;

/**
 * Notícias. Operador escreve e envia para revisão (e só altera as próprias enquanto
 * não publicadas); gerente e administrador publicam, devolvem e alteram qualquer uma.
 */
class PostResource extends Resource
{
    use UploadsImages;

    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo do site';

    protected static ?string $modelLabel = 'notícia';

    protected static ?string $pluralModelLabel = 'notícias';

    protected static ?string $slug = 'noticias';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    private static function user(): ?User
    {
        return auth()->user() instanceof User ? auth()->user() : null;
    }

    private static function isEditor(): bool
    {
        return static::user()?->managesMembers() ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        /** @var Post $record */
        return static::isEditor()
            || ($record->author_id === static::user()?->id && $record->status !== PostStatus::Published);
    }

    public static function canDelete(Model $record): bool
    {
        return static::canEdit($record);
    }

    public static function getNavigationBadge(): ?string
    {
        if (! static::isEditor()) {
            return null;
        }

        $count = Post::where('status', PostStatus::InReview)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Notícias aguardando revisão';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make()->columnSpan(2)->schema([
                    TextInput::make('title')->label('Título')->required()->maxLength(200)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (Get $get, Set $set, ?string $state, string $operation) {
                            if ($operation === 'create' || blank($get('slug'))) {
                                $set('slug', Str::slug((string) $state));
                            }
                        }),
                    TextInput::make('slug')->label('Endereço')->prefix('/noticias/')->required()->maxLength(200)
                        ->alphaDash()->unique(ignoreRecord: true)
                        ->helperText('Trocar depois de publicada quebra links já compartilhados.'),
                    Textarea::make('excerpt')->label('Resumo')->rows(2)->maxLength(300)
                        ->helperText('Aparece na lista de notícias e no compartilhamento. Em branco: o começo do texto.'),
                    RichEditor::make('body')->label('Texto')->required()
                        ->toolbarButtons([['bold', 'italic', 'underline', 'link'], ['h2', 'h3', 'blockquote'], ['bulletList', 'orderedList'], ['attachFiles'], ['undo', 'redo']])
                        ->fileAttachmentsDisk('site')
                        ->fileAttachmentsDirectory('uploads/noticias/anexos')
                        ->fileAttachmentsVisibility('public'),
                ]),
                Grid::make(1)->columnSpan(1)->schema([
                    Section::make('Publicação')->schema([
                        Select::make('status')->label('Situação')
                            ->options(fn () => static::isEditor()
                                ? PostStatus::class
                                : [PostStatus::Draft->value => PostStatus::Draft->getLabel(), PostStatus::InReview->value => PostStatus::InReview->getLabel()])
                            ->default(PostStatus::Draft->value)->required()->native(false)
                            ->helperText(fn () => static::isEditor() ? null : 'Quando terminar, mude para "Em revisão": a diretoria publica.'),
                        DateTimePicker::make('published_at')->label('Data de publicação')->seconds(false)
                            ->helperText('Em branco: a hora em que for publicada. Data futura agenda a publicação.')
                            ->visible(fn () => static::isEditor()),
                        Select::make('post_category_id')->label('Categoria')
                            ->relationship('category', 'name')
                            ->createOptionForm([
                                TextInput::make('name')->label('Nome')->required()->maxLength(120),
                            ])
                            ->createOptionUsing(fn (array $data) => PostCategory::create($data + ['slug' => Str::slug($data['name'])])->getKey())
                            ->searchable()->preload(),
                        Toggle::make('is_featured')->label('Destaque na página inicial')
                            ->visible(fn () => static::isEditor()),
                        Textarea::make('review_note')->label('Observação da revisão')->rows(3)
                            ->disabled(fn () => ! static::isEditor())
                            ->visible(fn (?Post $record) => static::isEditor() || filled($record?->review_note)),
                    ]),
                    Section::make('Capa')->schema([
                        static::imageUpload('cover', 'Imagem de capa', 'noticias')->hiddenLabel()
                            ->imageEditor()->imageEditorAspectRatioOptions(['16:9'])
                            ->helperText('16:9, pelo menos 1200 px de largura.'),
                    ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns([
                ImageColumn::make('cover')->label('')->disk('site')->imageHeight(40)->imageWidth(70),
                TextColumn::make('title')->label('Título')->searchable()->weight('medium')->limit(70)
                    ->description(fn (Post $record) => $record->category?->name),
                TextColumn::make('status')->label('Situação')->badge(),
                TextColumn::make('author.name')->label('Autor')->placeholder('—')->toggleable(),
                TextColumn::make('published_at')->label('Publicada em')->dateTime('d/m/Y H:i')->sortable()->placeholder('—'),
                TextColumn::make('updated_at')->label('Atualizada')->since()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->label('Situação')->options(PostStatus::class),
                SelectFilter::make('post_category_id')->label('Categoria')->relationship('category', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
                ActionGroup::make([
                    Action::make('view')->label('Ver no site')->icon(Heroicon::OutlinedEye)
                        ->url(fn (Post $record) => route('news.show', $record->slug), shouldOpenInNewTab: true)
                        ->visible(fn (Post $record) => $record->status === PostStatus::Published),
                    Action::make('publish')->label('Publicar')->icon(Heroicon::OutlinedCheckCircle)->color('success')
                        ->visible(fn (Post $record) => static::isEditor() && $record->status !== PostStatus::Published)
                        ->requiresConfirmation()
                        ->action(fn (Post $record) => $record->update(['status' => PostStatus::Published, 'review_note' => null])),
                    Action::make('return')->label('Devolver ao autor')->icon(Heroicon::OutlinedArrowUturnLeft)->color('warning')
                        ->visible(fn (Post $record) => static::isEditor() && $record->status === PostStatus::InReview)
                        ->schema([Textarea::make('review_note')->label('O que ajustar')->required()->rows(3)])
                        ->action(fn (Post $record, array $data) => $record->update(['status' => PostStatus::Rejected, 'review_note' => $data['review_note']])),
                    Action::make('unpublish')->label('Despublicar')->icon(Heroicon::OutlinedEyeSlash)->color('gray')
                        ->visible(fn (Post $record) => static::isEditor() && $record->status === PostStatus::Published)
                        ->requiresConfirmation()
                        ->action(fn (Post $record) => $record->update(['status' => PostStatus::Draft])),
                    DeleteAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/nova'),
            'edit' => Pages\EditPost::route('/{record}'),
        ];
    }
}
