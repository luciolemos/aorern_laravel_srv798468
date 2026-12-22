<?php

namespace App\Filament\Resources\Members\Pages;

use App\Models\AuditLog;
use App\Enums\UserRole;
use App\Filament\Resources\Members\MemberResource;
use App\Filament\Resources\MembershipApplications\MembershipApplicationResource;
use App\Models\Member;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EditMember extends EditRecord
{
    protected static string $resource = MemberResource::class;

    /** Histórico de atividades: a ficha tem dados pessoais, então abrir também fica registrado. */
    public function mount(int|string $record): void
    {
        parent::mount($record);

        AuditLog::record('member.viewed', $this->getRecord());
    }

    /**
     * Ano do NPOR ou número de aluno corrigidos: a matrícula acompanha ao salvar (1987-09 → 2010-09).
     * A carteirinha já emitida guarda a matrícula antiga, então o aviso lembra de emitir outra.
     */
    protected function afterSave(): void
    {
        /** @var Member $member */
        $member = $this->getRecord();
        if (! $member->registrationIsOutdated()) {
            return;
        }

        $old = $member->registration;
        $member->update(['registration' => Member::nextRegistration($member->npor_year, $member->military_number)]);
        $this->refreshFormData(['registration']);

        Notification::make()->warning()->persistent()
            ->title("Matrícula atualizada: {$old} → {$member->registration}")
            ->body($member->activeCard()->exists()
                ? 'A carteirinha em vigor ainda mostra a matrícula antiga. Emita uma nova na aba Carteirinhas.'
                : 'Ela acompanha o ano do NPOR e o número de aluno corrigidos.')
            ->send();
    }

    protected function getHeaderActions(): array
    {
        /** @var Member $member */
        $member = $this->getRecord();

        return [
            Action::make('viewApplication')
                ->label('Ver pedido de filiação')
                ->icon(Heroicon::OutlinedDocumentMagnifyingGlass)
                ->color('gray')
                ->visible(fn () => $member->application !== null && MembershipApplicationResource::canView($member->application))
                ->url(fn () => MembershipApplicationResource::getUrl('view', ['record' => $member->application])),
            // Ano do NPOR ou número de aluno corrigidos depois do cadastro: refaz a matrícula a partir deles.
            Action::make('refreshRegistration')
                ->label('Refazer matrícula')
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('warning')
                ->visible(fn () => $member->registrationIsOutdated())
                ->requiresConfirmation()
                ->modalHeading('Refazer a matrícula')
                ->modalDescription(fn () => "A matrícula {$member->registration} não corresponde ao ano do NPOR e ao número de aluno salvos. "
                    .'Ela passará a ser '.Member::nextRegistration($member->npor_year, $member->military_number)
                    .'. A carteirinha já emitida guarda a matrícula antiga: depois, emita uma nova na aba Carteirinhas.')
                ->modalSubmitActionLabel('Refazer')
                ->action(function () use ($member) {
                    $old = $member->registration;
                    $member->update(['registration' => Member::nextRegistration($member->npor_year, $member->military_number)]);
                    $this->refreshFormData(['registration']);
                    Notification::make()->success()->title("Matrícula refeita: {$old} → {$member->registration}")->send();
                }),
            // Associado cadastrado direto no painel (sem pedido pelo site) não tem conta.
            Action::make('createAccess')
                ->label('Criar acesso')
                ->icon(Heroicon::OutlinedKey)
                ->color('gray')
                ->visible(fn () => $member->user_id === null && MemberResource::canEdit($member))
                ->modalDescription('Cria a conta da área do associado. Informe a senha provisória ao associado; ele pode trocá-la depois.')
                ->fillForm(['email' => $member->email, 'password' => Str::password(10, symbols: false)])
                ->schema([
                    // Regra do Laravel, não ->unique() do Filament: nesta página ele somava "members.id <> ficha aberta"
                    // à consulta na tabela users, e o banco recusava (coluna inexistente).
                    TextInput::make('email')->label('E-mail de acesso')->email()->required()
                        ->rule(Rule::unique('users', 'email'))
                        ->validationMessages(['unique' => 'Já existe uma conta com este e-mail. Ligue o associado a ela em Usuários e perfis, ou use outro e-mail.']),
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
