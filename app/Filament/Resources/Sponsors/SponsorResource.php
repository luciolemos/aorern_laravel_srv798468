<?php

namespace App\Filament\Resources\Sponsors;

use App\Filament\Concerns\UploadsImages;
use App\Models\Sponsor;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

/** Patrocinadores e apoiadores (faixa no rodapé da página inicial). */
class SponsorResource extends Resource
{
    use UploadsImages;

    protected static ?string $model = Sponsor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo do site';

    protected static ?string $modelLabel = 'patrocinador';

    protected static ?string $pluralModelLabel = 'patrocinadores';

    protected static ?string $slug = 'patrocinadores';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Nome')->required()->maxLength(160),
            Toggle::make('is_active')->label('Exibir no site')->default(true)->inline(false),
            Textarea::make('description')->label('Descrição curta')->rows(2)->maxLength(500)->columnSpanFull(),
            static::imageUpload('logo', 'Logo', 'patrocinadores')->required()
                ->helperText('Fundo transparente (PNG ou WebP) fica melhor.'),
            static::imageUpload('banner', 'Banner (opcional)', 'patrocinadores')
                ->imageEditor()->imageEditorAspectRatioOptions(['3:1']),
            Section::make('Contatos')->columns(2)->columnSpanFull()->compact()->schema([
                TextInput::make('website')->label('Site')->url()->maxLength(255)->placeholder('https://'),
                TextInput::make('instagram')->label('Instagram')->maxLength(160)->placeholder('@perfil'),
                TextInput::make('whatsapp')->label('WhatsApp')->tel()->mask('(99) 99999-9999')->maxLength(24),
                TextInput::make('phone')->label('Telefone')->tel()->maxLength(32),
                TextInput::make('email')->label('E-mail')->email()->maxLength(160),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                ImageColumn::make('logo')->label('')->disk('site')->imageHeight(40),
                TextColumn::make('name')->label('Nome')->searchable()->weight('medium')->description(fn (Sponsor $record) => $record->website),
                ToggleColumn::make('is_active')->label('No site'),
            ])
            ->recordActions([EditAction::make()->modalWidth(Width::ThreeExtraLarge), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageSponsors::route('/')];
    }
}
