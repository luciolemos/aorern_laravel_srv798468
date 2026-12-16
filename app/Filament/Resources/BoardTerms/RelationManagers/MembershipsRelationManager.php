<?php

namespace App\Filament\Resources\BoardTerms\RelationManagers;

use App\Enums\MemberStatus;
use App\Enums\UserRole;
use App\Models\BoardMembership;
use App\Models\BoardPosition;
use App\Models\Member;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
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
            Select::make('board_position_id')->label('Cargo')
                ->options(fn () => BoardPosition::orderBy('sort')->pluck('name', 'id'))
                ->required()->searchable()->preload()
                ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule) => $rule->where('board_term_id', $this->getOwnerRecord()->getKey()))
                ->validationMessages(['unique' => 'Este cargo já está ocupado neste mandato.']),
            Select::make('member_id')->label('Associado')
                ->relationship('member', 'name', fn ($query) => $query->where('status', MemberStatus::Ativo))
                ->getOptionLabelFromRecordUsing(fn (Member $record) => "{$record->name} ({$record->registration})")
                ->searchable(['name', 'war_name', 'registration'])->required(),
            Select::make('panel_role')->label('Acesso ao painel pelo cargo')
                ->options(collect(UserRole::boardGrantable())->mapWithKeys(fn (UserRole $r) => [$r->value => $r->getLabel().' — '.$r->getDescription()]))
                ->placeholder('Nenhum')
                ->helperText('Vale enquanto o mandato estiver em exercício e o associado tiver conta. Sem cargo com acesso, a conta volta a "associado". Administradores não mudam.'),
            Textarea::make('notes')->label('Observações')->rows(2)->maxLength(1000),
        ])->columns(1);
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
                CreateAction::make()->mutateDataUsing(fn (array $data) => $data + [
                    'sort' => (int) BoardPosition::whereKey($data['board_position_id'])->value('sort'),
                ]),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
