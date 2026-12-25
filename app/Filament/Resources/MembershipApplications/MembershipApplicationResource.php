<?php

namespace App\Filament\Resources\MembershipApplications;

use App\Enums\ApplicationStatus;
use App\Filament\Concerns\ManagersWrite;
use App\Filament\Resources\MembershipApplications\Actions\ReviewApplicationActions;
use App\Filament\Resources\Members\MemberResource;
use App\Models\MembershipApplication;
use App\Support\Address;
use App\Support\Cpf;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use UnitEnum;

/**
 * Solicitações de filiação feitas pelo site. Não há cadastro nem edição pelo painel:
 * a secretaria analisa e decide (aprovar, pedir complementação ou rejeitar).
 */
class MembershipApplicationResource extends Resource
{
    use ManagersWrite;

    protected static ?string $model = MembershipApplication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static string|UnitEnum|null $navigationGroup = 'Associados';

    protected static ?string $modelLabel = 'solicitação de filiação';

    protected static ?string $pluralModelLabel = 'filiações';

    protected static ?string $navigationLabel = 'Filiações';

    protected static ?string $slug = 'filiacoes';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $open = MembershipApplication::open()->count();

        return $open > 0 ? (string) $open : null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Pedidos aguardando análise';
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Grid::make(1)->columnSpan(2)->schema([
                    Section::make('Dados pessoais')
                        ->columns(2)
                        ->schema([
                            TextEntry::make('name')->label('Nome completo')->weight('semibold')->columnSpanFull(),
                            TextEntry::make('cpf')->label('CPF')->formatStateUsing(fn ($state) => Cpf::format($state))->copyable(),
                            TextEntry::make('birth_date')->label('Nascimento')->date('d/m/Y'),
                            TextEntry::make('rg')->label('RG'),
                            TextEntry::make('email')->label('E-mail')->copyable(),
                            TextEntry::make('phone')->label('Telefone')->copyable(),
                            TextEntry::make('birth_city')->label('Naturalidade')->placeholder('—')
                                ->formatStateUsing(fn ($state, MembershipApplication $record) => collect([$state, $record->birth_state])->filter()->implode('/')),
                            TextEntry::make('address')->label('Endereço')->placeholder('Não informado')->columnSpanFull()
                                ->state(fn (MembershipApplication $record) => Address::line($record)),
                            TextEntry::make('mother_name')->label('Mãe')->placeholder('—'),
                            TextEntry::make('father_name')->label('Pai')->placeholder('—'),
                        ]),
                    Section::make('Dados da formação (NPOR)')
                        ->columns(3)
                        ->schema([
                            TextEntry::make('npor_declared_at')->label('Formação no NPOR do 16º BI Mtz')
                                ->formatStateUsing(fn ($state) => 'Declarada em '.$state->format('d/m/Y H:i'))
                                ->placeholder('Não declarada')->badge()->color(fn ($state) => $state ? 'success' : 'warning')->columnSpanFull(),
                            TextEntry::make('npor_year')->label('Ano do NPOR'),
                            TextEntry::make('npor_class')->label('Turma')->placeholder('—'),
                            TextEntry::make('military_number')->label('Número'),
                            TextEntry::make('rank')->label('Posto/graduação'),
                            TextEntry::make('war_name')->label('Nome de guerra'),
                            TextEntry::make('branch')->label('Arma/quadro/serviço'),
                            TextEntry::make('military_situation')->label('Situação militar')->placeholder('—')->columnSpanFull(),
                        ]),
                    Section::make('Anuidade')
                        ->schema([
                            TextEntry::make('annual_fee_acknowledged_at')->hiddenLabel()->badge()
                                ->formatStateUsing(fn ($state) => 'Declarou ciência em '.$state->format('d/m/Y H:i'))
                                ->placeholder('Pedido anterior à declaração de ciência')
                                ->color(fn ($state) => $state ? 'success' : 'gray')
                                ->helperText('Pelo estatuto, a anuidade vem da categoria: obrigatória para efetivo e benemérito, facultativa para fundador e honorário, isenta para aluno.'),
                        ]),
                    Section::make('Documentos enviados')
                        ->schema([
                            TextEntry::make('documents')
                                ->hiddenLabel()
                                ->state(fn (MembershipApplication $record) => static::documentLinks($record))
                                ->html(),
                            TextEntry::make('applicant_notes')->label('Observações do solicitante')->placeholder('Nenhuma')
                                ->extraAttributes(['class' => 'whitespace-pre-line']),
                        ]),
                ]),
                Grid::make(1)->columnSpan(1)->schema([
                    Section::make('Situação')
                        ->schema([
                            ImageEntry::make('photo')->hiddenLabel()->disk('site')->state(fn (MembershipApplication $record) => $record->displayPhoto())->imageHeight(180)->extraImgAttributes(['class' => 'rounded-lg object-cover']),
                            TextEntry::make('status')->label('Situação')->badge(),
                            TextEntry::make('category')->label('Categoria')->badge()
                                ->visible(fn (MembershipApplication $record) => $record->status === ApplicationStatus::Aprovada),
                            TextEntry::make('admin_notes')->label('Observação da secretaria')->placeholder('Nenhuma')
                                ->extraAttributes(['class' => 'whitespace-pre-line']),
                            TextEntry::make('member.registration')->label('Associado')
                                ->url(fn (MembershipApplication $record) => $record->member ? MemberResource::getUrl('edit', ['record' => $record->member]) : null)
                                ->visible(fn (MembershipApplication $record) => $record->member_id !== null),
                        ]),
                    Section::make('Registro')
                        ->collapsible()
                        ->schema([
                            TextEntry::make('created_at')->label('Enviado em')->dateTime('d/m/Y H:i'),
                            TextEntry::make('complemented_at')->label('Complementado em')->dateTime('d/m/Y H:i')->placeholder('—'),
                            TextEntry::make('reviewed_at')->label('Última decisão')->dateTime('d/m/Y H:i')->placeholder('Ainda não analisado'),
                            TextEntry::make('reviewer.name')->label('Por')->placeholder('—'),
                            TextEntry::make('notified_at')->label('Último e-mail ao solicitante')->dateTime('d/m/Y H:i')->placeholder('—'),
                            TextEntry::make('notification_error')->label('Falha no e-mail')->color('danger')
                                ->visible(fn (MembershipApplication $record) => filled($record->notification_error)),
                        ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('photo')->label('')->disk('site')->state(fn (MembershipApplication $record) => $record->displayPhoto())->circular()->imageSize(40),
                TextColumn::make('name')->label('Nome')->searchable()->weight('medium')
                    ->description(fn (MembershipApplication $record) => trim("{$record->rank} {$record->war_name}")),
                TextColumn::make('cpf')->label('CPF')->formatStateUsing(fn ($state) => Cpf::format($state))->searchable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('npor_year')->label('NPOR')->sortable(),
                TextColumn::make('city')->label('Cidade')->formatStateUsing(fn ($state, MembershipApplication $record) => collect([$state, $record->state])->filter()->implode('/'))->placeholder('—')->toggleable(),
                TextColumn::make('status')->label('Situação')->badge(),
                TextColumn::make('created_at')->label('Enviado em')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('npor_year')->label('Ano do NPOR')
                    ->options(fn () => MembershipApplication::query()->distinct()->orderByDesc('npor_year')->pluck('npor_year', 'npor_year')->all()),
            ])
            ->recordActions([
                ViewAction::make(),
                ActionGroup::make(ReviewApplicationActions::all()),
            ]);
    }

    public static function documentLinks(MembershipApplication $record): HtmlString
    {
        $documents = $record->documents ?? [];

        if ($documents === []) {
            return new HtmlString('<span class="text-gray-500">Nenhum documento.</span>');
        }

        $items = collect($documents)->map(function (string $path, int $index) use ($record) {
            $url = route('panel.application-document', ['application' => $record, 'index' => $index]);
            $name = e(basename($path));
            $kind = e(MembershipApplication::documentKind($path));

            return "<li><span class=\"text-gray-500\">{$kind}:</span> <a href=\"{$url}\" target=\"_blank\" class=\"text-primary-600 underline\">{$name}</a></li>";
        })->implode('');

        return new HtmlString("<ul class=\"list-disc ps-5 space-y-1\">{$items}</ul>");
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMembershipApplications::route('/'),
            'view' => Pages\ViewMembershipApplication::route('/{record}'),
        ];
    }
}
