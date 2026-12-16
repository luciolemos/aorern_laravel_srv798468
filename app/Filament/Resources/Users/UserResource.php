<?php

namespace App\Filament\Resources\Users;

use App\Enums\UserRole;
use App\Filament\Concerns\AdminOnly;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/** Contas de acesso e perfis (só administradores). */
class UserResource extends Resource
{
    use AdminOnly;

    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|UnitEnum|null $navigationGroup = 'Administração';

    protected static ?string $modelLabel = 'usuário';

    protected static ?string $pluralModelLabel = 'usuários e perfis';

    protected static ?string $slug = 'usuarios';

    public static function canDelete(Model $record): bool
    {
        return $record->getKey() !== auth()->id();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->label('Nome')->required()->maxLength(160),
            TextInput::make('email')->label('E-mail')->email()->required()->maxLength(160)->unique(ignoreRecord: true),
            TextInput::make('password')->label('Senha')->password()->revealable()
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn (?string $state) => filled($state))
                ->minLength(8)
                ->helperText(fn (string $operation) => $operation === 'edit' ? 'Em branco: mantém a senha atual.' : null),
            Toggle::make('is_active')->label('Conta ativa')->default(true)->inline(false)
                ->disabled(fn (?User $record) => $record?->getKey() === auth()->id())
                ->helperText('Desativada: não entra no site nem no painel.'),
            Radio::make('role')->label('Perfil')->options(UserRole::class)->default(UserRole::Associado->value)->required()->columnSpanFull()
                ->disabled(fn (?User $record) => $record?->getKey() === auth()->id())
                ->helperText('Associados com cargo na diretoria recebem o perfil do cargo automaticamente.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->label('Nome')->searchable()->weight('medium')->description(fn (User $record) => $record->email),
                TextColumn::make('role')->label('Perfil')->badge(),
                IconColumn::make('is_active')->label('Ativa')->boolean(),
                IconColumn::make('two_factor')->label('2FA')->boolean()
                    ->state(fn (User $record) => $record->hasTwoFactorEnabled())
                    ->visible(true),
                TextColumn::make('last_login_at')->label('Último acesso')->since()->placeholder('Nunca')->sortable(),
            ])
            ->filters([
                SelectFilter::make('role')->label('Perfil')->options(UserRole::class),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('reset2fa')->label('Zerar 2FA')->icon(Heroicon::OutlinedKey)->color('warning')
                    ->visible(fn (User $record) => $record->hasTwoFactorEnabled() && $record->getKey() !== auth()->id())
                    ->requiresConfirmation()
                    ->modalDescription('Para quem perdeu o celular e os códigos de recuperação. No próximo login, o painel pede para configurar o app de novo.')
                    ->action(fn (User $record) => $record->forceFill(['app_authentication_secret' => null, 'app_authentication_recovery_codes' => null])->save()),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageUsers::route('/')];
    }
}
