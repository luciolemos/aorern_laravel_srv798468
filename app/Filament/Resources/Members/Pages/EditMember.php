<?php

namespace App\Filament\Resources\Members\Pages;

use App\Enums\UserRole;
use App\Filament\Resources\Members\MemberResource;
use App\Models\Member;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class EditMember extends EditRecord
{
    protected static string $resource = MemberResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (blank($data['registration'] ?? null)) {
            $data['registration'] = $this->getRecord()->registration;
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        /** @var Member $member */
        $member = $this->getRecord();

        return [
            // Associado cadastrado direto no painel (sem pedido pelo site) não tem conta.
            Action::make('createAccess')
                ->label('Criar acesso')
                ->icon(Heroicon::OutlinedKey)
                ->color('gray')
                ->visible(fn () => $member->user_id === null && MemberResource::canEdit($member))
                ->modalDescription('Cria a conta da área do associado. Informe a senha provisória ao associado; ele pode trocá-la depois.')
                ->fillForm(['email' => $member->email, 'password' => Str::password(10, symbols: false)])
                ->schema([
                    TextInput::make('email')->label('E-mail de acesso')->email()->required()->unique(User::class, 'email'),
                    TextInput::make('password')->label('Senha provisória')->required()->minLength(8),
                ])
                ->action(function (array $data) use ($member) {
                    $user = User::create([
                        'name' => $member->name,
                        'email' => $data['email'],
                        'password' => $data['password'],
                        'role' => UserRole::Associado,
                        'is_active' => true,
                    ]);
                    $member->update(['user_id' => $user->id, 'email' => $member->email ?: $data['email']]);
                    Notification::make()->title('Acesso criado')->body("Login: {$data['email']}")->success()->send();
                }),
            DeleteAction::make()
                ->modalDescription('Apaga o cadastro do associado e as carteirinhas. A conta de acesso continua (bloqueie em Usuários, se for o caso). Para quem saiu da associação, prefira mudar a situação para "Desligado".'),
        ];
    }
}
