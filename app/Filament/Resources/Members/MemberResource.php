<?php

namespace App\Filament\Resources\Members;

use App\Enums\MemberCategory;
use App\Enums\MemberStatus;
use App\Filament\Concerns\ManagersWrite;
use App\Filament\Concerns\UploadsImages;
use App\Models\Member;
use App\Support\Cpf;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;
use UnitEnum;

class MemberResource extends Resource
{
    use ManagersWrite, UploadsImages;

    protected static ?string $model = Member::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Associados';

    protected static ?string $modelLabel = 'associado';

    protected static ?string $pluralModelLabel = 'associados';

    protected static ?string $slug = 'associados';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'war_name', 'registration', 'cpf', 'email'];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Grid::make(1)->columnSpan(2)->schema([
                    Section::make('Dados pessoais')
                        ->columns(2)
                        ->schema([
                            TextInput::make('name')->label('Nome completo')->required()->maxLength(160)->extraInputAttributes(['class' => 'uppercase', 'autocapitalize' => 'characters'])->columnSpanFull(),
                            TextInput::make('cpf')->label('CPF')->required()->mask('999.999.999-99')
                                ->formatStateUsing(fn (?string $state) => Cpf::format($state))
                                ->dehydrateStateUsing(fn (?string $state) => Cpf::digits($state))
                                ->rule(fn () => function (string $attribute, $value, \Closure $fail) {
                                    if (! Cpf::isValid($value)) {
                                        $fail('CPF inválido.');
                                    }
                                })
                                ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule, $state) => $rule->where('cpf', Cpf::digits($state))),
                            DatePicker::make('birth_date')->label('Nascimento'),
                            TextInput::make('rg')->label('RG')->maxLength(40),
                            TextInput::make('cam')->label('CAM')->maxLength(40),
                            TextInput::make('email')->label('E-mail')->email()->maxLength(160),
                            TextInput::make('phone')->label('Telefone')->tel()->mask('(99) 99999-9999')->maxLength(20),
                            TextInput::make('city')->label('Cidade')->maxLength(120),
                            Select::make('state')->label('UF')->options(array_combine(config('site.states'), config('site.states')))->searchable(),
                            TextInput::make('mother_name')->label('Nome da mãe')->maxLength(160)->extraInputAttributes(['class' => 'uppercase', 'autocapitalize' => 'characters']),
                            TextInput::make('father_name')->label('Nome do pai')->maxLength(160)->extraInputAttributes(['class' => 'uppercase', 'autocapitalize' => 'characters']),
                        ]),
                    Section::make('Dados militares (NPOR)')
                        ->columns(3)
                        ->schema([
                            TextInput::make('npor_year')->label('Ano do NPOR')->numeric()->minValue(1940)->maxValue((int) date('Y'))->length(4),
                            TextInput::make('npor_class')->label('Turma')->maxLength(80),
                            TextInput::make('military_number')->label('Número')->maxLength(10),
                            Select::make('rank')->label('Posto/graduação')->options(array_combine(config('site.ranks'), config('site.ranks')))->searchable(),
                            TextInput::make('war_name')->label('Nome de guerra')->maxLength(60)->extraInputAttributes(['class' => 'uppercase', 'autocapitalize' => 'characters']),
                            Select::make('branch')->label('Arma/quadro/serviço')->options(array_combine(config('site.branches'), config('site.branches')))->searchable(),
                            TextInput::make('military_situation')->label('Situação militar')->maxLength(120)->columnSpanFull(),
                        ]),
                ]),
                Grid::make(1)->columnSpan(1)->schema([
                    Section::make('Quadro social')
                        ->schema([
                            static::imageUpload('photo', 'Foto', 'associados')
                                ->avatar()->imageEditor()->imageEditorAspectRatioOptions(['1:1'])
                                ->helperText('Usada na carteirinha. Quadrada, rosto centralizado.'),
                            TextInput::make('registration')->label('Matrícula')
                                ->helperText('Em branco: gerada do ano do NPOR e do número (AAAA-NN, ex.: 2010-10).')
                                ->maxLength(30)->unique(ignoreRecord: true),
                            Select::make('category')->label('Categoria')
                                ->options(fn (?Member $record) => $record?->category?->nextOptions() ?? MemberCategory::class)
                                ->default(MemberCategory::Provisorio->value)
                                ->helperText('Provisório pode ir para qualquer categoria; efetivo só para honorário, fundador, benemérito ou veterano; aluno só para efetivo.')
                                ->required()->native(false),
                            Select::make('status')->label('Situação')->options(MemberStatus::class)
                                ->default(MemberStatus::Ativo->value)->required()->native(false),
                            DatePicker::make('joined_on')->label('Associado desde')->default(today()),
                            Placeholder::make('account')->label('Conta de acesso')
                                ->content(fn (?Member $record) => $record?->user
                                    ? "{$record->user->email} ({$record->user->role->getLabel()})"
                                    : 'Sem conta. Use "Criar acesso" no topo da página.')
                                ->visibleOn('edit'),
                        ]),
                    Section::make('Observações internas')
                        ->schema([
                            Textarea::make('notes')->hiddenLabel()->rows(5)->maxLength(5000),
                        ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                ImageColumn::make('photo')->label('')->disk('site')->circular()->imageSize(40),
                TextColumn::make('name')->label('Nome')->searchable(['name', 'war_name', 'cpf', 'email'])->sortable()->weight('medium')
                    ->description(fn (Member $record) => trim("{$record->rank} {$record->war_name}")),
                TextColumn::make('registration')->label('Matrícula')->searchable()->sortable()->copyable(),
                TextColumn::make('npor_year')->label('NPOR')->sortable(),
                TextColumn::make('category')->label('Categoria')->badge(),
                TextColumn::make('status')->label('Situação')->badge(),
                TextColumn::make('city')->label('Cidade')->formatStateUsing(fn ($state, Member $record) => $record->location())->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('phone')->label('Telefone')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('user.role')->label('Acesso')->badge()->placeholder('Sem conta')->toggleable(),
            ])
            ->filters([
                SelectFilter::make('category')->label('Categoria')->options(MemberCategory::class),
                SelectFilter::make('status')->label('Situação')->options(MemberStatus::class)->default(MemberStatus::Ativo->value),
                SelectFilter::make('npor_year')->label('Ano do NPOR')
                    ->options(fn () => Member::query()->whereNotNull('npor_year')->distinct()->orderByDesc('npor_year')->pluck('npor_year', 'npor_year')->all()),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\DigitalCardsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMembers::route('/'),
            'create' => Pages\CreateMember::route('/novo'),
            'edit' => Pages\EditMember::route('/{record}'),
        ];
    }
}
