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
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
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

    protected static string|UnitEnum|null $navigationGroup = 'Site e contato';

    protected static ?string $modelLabel = 'patrocinador';

    protected static ?string $pluralModelLabel = 'patrocinadores';

    protected static ?string $slug = 'patrocinadores';

    protected static ?int $navigationSort = 4;

    /** Perfil de rede social: @nome, nome ou endereço https completo. */
    protected const PROFILE = '~^(https?://\S+|@?[A-Za-z0-9._-]{1,100})$~';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Nome')->required()->maxLength(160),
            Toggle::make('is_active')->label('Exibir no site')->default(true)->inline(false),
            Textarea::make('description')->label('Descrição curta')->rows(2)->maxLength(500)->columnSpanFull(),
            Group::make([
                static::imageUpload('logo', 'Logo', 'patrocinadores')->required()
                    ->helperText('Ao salvar, a logo é nivelada com as outras: fundo de cor sólida removido, margens recortadas e tamanho ajustado. Fundo transparente (PNG, WebP ou SVG convertido) dá o melhor resultado.'),
                ToggleButtons::make('logo_dark')->label('Fundo da logo no site')->boolean('Escuro', 'Claro')->grouped()->default(false)
                    ->icons([1 => Heroicon::OutlinedMoon, 0 => Heroicon::OutlinedSun])->colors([1 => 'primary', 0 => 'primary'])
                    ->helperText('Escuro (oliva) para logos brancas ou feitas para fundo preto; claro (branco) para as demais.'),
            ]),
            static::imageUpload('banner', 'Banner (opcional)', 'patrocinadores')
                ->imageEditor()->imageEditorAspectRatioOptions(['3:1'])
                ->helperText('Horizontal, 3:1. Aparece na ficha que abre ao clicar na logo, no site.'),
            Section::make('Contatos e redes sociais')->columns(2)->columnSpanFull()->compact()
                ->description('Cada campo preenchido vira um botão na ficha que abre ao clicar na logo, no site. Deixe em branco o que o patrocinador não tem.')
                ->schema([
                    TextInput::make('website')->label('Site')->url()->maxLength(255)->placeholder('https://'),
                    TextInput::make('instagram')->label('Instagram')->maxLength(160)->placeholder('@perfil')
                        ->regex(static::PROFILE)->validationMessages(['regex' => 'Use @perfil ou o endereço completo (https://...).']),
                    TextInput::make('facebook')->label('Facebook')->maxLength(255)->placeholder('nome da página ou https://facebook.com/...')
                        ->regex(static::PROFILE)->validationMessages(['regex' => 'Use o nome da página ou o endereço completo (https://...).']),
                    TextInput::make('whatsapp')->label('WhatsApp')->tel()->mask('(99) 99999-9999')->maxLength(24),
                    TextInput::make('tiktok')->label('TikTok')->maxLength(255)->placeholder('@perfil')
                        ->regex(static::PROFILE)->validationMessages(['regex' => 'Use @perfil ou o endereço completo (https://...).']),
                    TextInput::make('youtube')->label('YouTube')->maxLength(255)->placeholder('@canal ou https://youtube.com/...')
                        ->regex(static::PROFILE)->validationMessages(['regex' => 'Use @canal ou o endereço completo (https://...).']),
                    TextInput::make('linkedin')->label('LinkedIn')->url()->maxLength(255)->placeholder('https://www.linkedin.com/...'),
                    TextInput::make('phone')->label('Telefone')->tel()->maxLength(32),
                    TextInput::make('email')->label('E-mail')->email()->maxLength(160),
                    Textarea::make('whatsapp_message')->label('Mensagem do WhatsApp')->rows(2)->maxLength(300)->columnSpanFull()
                        ->placeholder(Sponsor::WHATSAPP_MESSAGE)
                        ->helperText('Texto que já vem escrito quando o visitante abre o WhatsApp; ele pode mudar antes de enviar. Em branco, vale o texto padrão acima. {nome} vira o nome do patrocinador.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                ImageColumn::make('logo')->label('')->disk('site')->imageHeight(40)
                    ->extraImgAttributes(fn (Sponsor $record) => ['class' => 'rounded-sm', 'style' => $record->logo_dark ? 'background:#14180c' : 'background:#fff;outline:1px solid #e7e0c9']),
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
