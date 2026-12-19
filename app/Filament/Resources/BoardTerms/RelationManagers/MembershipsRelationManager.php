<?php

namespace App\Filament\Resources\BoardTerms\RelationManagers;

use App\Enums\MemberStatus;
use App\Enums\UserRole;
use App\Models\BoardMembership;
use App\Models\BoardPosition;
use App\Models\Member;
use App\Models\User;
use Closure;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

/** Composição do mandato: quem ocupa cada cargo. */
class MembershipsRelationManager extends RelationManager
{
    protected static string $relationship = 'memberships';

    protected static ?string $title = 'Composição';

    protected static ?string $modelLabel = 'membro da diretoria';

    public function isReadOnly(): bool
    {
        return ! (auth()->user() instanceof User && auth()->user()->managesMembers());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            // Cargos agrupados (Diretoria executiva, Conselho fiscal); os já preenchidos aparecem desabilitados.
            Select::make('board_position_id')->label('Cargo')
                ->options(fn (?BoardMembership $record) => $this->positionOptions($record))
                ->disableOptionWhen(fn (string $value, ?BoardMembership $record) => $this->isFull((int) $value, $record))
                ->required()->searchable()->preload()->native(false)
                ->rule(fn (?BoardMembership $record) => function (string $attribute, $value, Closure $fail) use ($record) {
                    $position = BoardPosition::find($value);
                    if ($position && $this->isFull($position->id, $record)) {
                        $fail($position->seats > 1
                            ? "As {$position->seats} vagas de {$position->name} já estão ocupadas neste mandato."
                            : 'Este cargo já está ocupado neste mandato.');
                    }
                }),
            Select::make('member_id')->label('Associado')
                ->relationship('member', 'name', fn ($query) => $query->where('status', MemberStatus::Ativo)->orderBy('name'))
                ->getOptionLabelFromRecordUsing(fn (Member $record) => "{$record->name} ({$record->registration})")
                ->disableOptionWhen(fn (string $value, ?BoardMembership $record) => $this->getOwnerRecord()->memberships()
                    ->where('member_id', $value)->when($record, fn ($q) => $q->whereKeyNot($record->getKey()))->exists())
                ->searchable(['name', 'war_name', 'registration'])->preload()->required()->live()
                ->helperText('Só associados ativos. Quem já tem cargo neste mandato aparece desabilitado.')
                ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule) => $rule->where('board_term_id', $this->getOwnerRecord()->getKey()))
                ->validationMessages(['unique' => 'Este associado já ocupa um cargo neste mandato.']),
            Select::make('panel_role')->label('Acesso ao painel pelo cargo')
                ->options(collect(UserRole::boardGrantable())->mapWithKeys(fn (UserRole $r) => [$r->value => $r->getLabel().' — '.$r->getDescription()]))
                ->placeholder('Nenhum')->native(false)
                ->helperText(fn (Get $get) => $this->panelRoleHint($get('member_id'))),
            Textarea::make('notes')->label('Observações')->rows(2)->maxLength(1000),
        ])->columns(1);
    }

    /** @return array<string, array<int, string>> cargos por grupo, com as vagas livres quando há mais de uma */
    private function positionOptions(?BoardMembership $record): array
    {
        $termId = $this->getOwnerRecord()->getKey();

        return BoardPosition::orderBy('sort')->get()
            ->groupBy(fn (BoardPosition $p) => $p->group ?: 'Outros cargos')
            ->map(fn ($positions) => $positions->mapWithKeys(function (BoardPosition $p) use ($termId, $record) {
                $free = $p->seats - $p->occupiedIn($termId, $record?->getKey());
                $note = match (true) {
                    $free <= 0 => ' (ocupado)',
                    $p->seats > 1 => " ({$free} de {$p->seats} vagas livres)",
                    default => '',
                };

                return [$p->id => $p->name.$note];
            })->all())
            ->all();
    }

    private function isFull(int $positionId, ?BoardMembership $record): bool
    {
        $position = BoardPosition::find($positionId);

        return $position !== null
            && $position->occupiedIn($this->getOwnerRecord()->getKey(), $record?->getKey()) >= $position->seats;
    }

    private function panelRoleHint(mixed $memberId): string
    {
        $base = 'Vale enquanto o mandato estiver em exercício. Sem cargo com acesso, a conta volta a "associado". Administradores não mudam.';
        if (! $memberId) {
            return $base;
        }

        $member = Member::with('user')->find($memberId);

        return match (true) {
            ! $member?->user => 'Atenção: este associado ainda não tem conta no site, então o acesso só passa a valer quando ele tiver uma. '.$base,
            $member->user->isAdmin() => 'Este associado já é administrador: o perfil escolhido aqui não altera o acesso dele.',
            default => $base,
        };
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort', fn () => ! $this->isReadOnly())
            ->columns([
                ImageColumn::make('member.photo')->label('')->disk('site')->circular()->imageSize(36),
                TextColumn::make('position.name')->label('Cargo')->weight('medium')
                    ->description(fn (BoardMembership $record) => $record->position?->group),
                TextColumn::make('member.name')->label('Associado')
                    ->description(fn (BoardMembership $record) => trim("{$record->member?->rank} {$record->member?->war_name}")),
                TextColumn::make('panel_role')->label('Acesso ao painel')->badge()->placeholder('—'),
            ])
            ->headerActions([
                CreateAction::make()->label('Adicionar à diretoria')
                    ->mutateDataUsing(fn (array $data) => static::withPositionSort($data)),
            ])
            ->recordActions([
                EditAction::make()->mutateDataUsing(fn (array $data) => static::withPositionSort($data)),
                DeleteAction::make(),
            ])
            ->emptyStateHeading('Ninguém na diretoria deste mandato')
            ->emptyStateDescription('Use "Adicionar à diretoria" para escolher o cargo e o associado. A página Diretoria do site mostra o mandato em exercício.');
    }

    /** A ordem na página Diretoria segue a ordem dos cargos (também ao trocar o cargo). */
    private static function withPositionSort(array $data): array
    {
        return ['sort' => (int) BoardPosition::whereKey($data['board_position_id'])->value('sort')] + $data;
    }
}
