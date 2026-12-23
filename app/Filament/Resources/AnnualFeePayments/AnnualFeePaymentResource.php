<?php

namespace App\Filament\Resources\AnnualFeePayments;

use App\Enums\AnnualFee;
use App\Enums\FeePaymentMethod;
use App\Enums\FeePaymentStatus;
use App\Filament\Concerns\ManagersWrite;
use App\Models\AnnualFeePayment;
use App\Models\User;
use App\Services\AnnualFeeWorkflow;
use App\Support\FeeSituation;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

/**
 * Anuidades (Estatuto, Art. 46, f e 50, d): a tesouraria confere os comprovantes enviados pelos associados
 * e lança o que recebeu direto. Todos do painel consultam; gerente e administrador lançam e conferem.
 */
class AnnualFeePaymentResource extends Resource
{
    use ManagersWrite;

    protected static ?string $model = AnnualFeePayment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static string|UnitEnum|null $navigationGroup = 'Associados';

    protected static ?string $modelLabel = 'pagamento de anuidade';

    protected static ?string $pluralModelLabel = 'anuidades';

    protected static ?string $navigationLabel = 'Anuidades';

    protected static ?string $slug = 'anuidades';

    protected static ?int $navigationSort = 3;

    public static function getNavigationBadge(): ?string
    {
        $pending = AnnualFeePayment::query()->where('status', FeePaymentStatus::Pendente)->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Comprovantes aguardando conferência';
    }

    /** @param  ?\Closure(Get): ?int  $memberId  associado fixo (na ficha do associado); sem ele, o formulário pede o associado */
    public static function formSchema(?\Closure $memberId = null): array
    {
        $withMember = $memberId === null;
        $memberId ??= fn (Get $get) => $get('member_id') ? (int) $get('member_id') : null;
        $thisYear = (int) now()->year;
        $years = range(max($thisYear, FeeSituation::startYear()) + 1, min($thisYear, FeeSituation::startYear()) - 5);

        return [
            ...($withMember ? [Select::make('member_id')->label('Associado')
                ->relationship('member', 'name')->searchable()->preload()->required()
                ->getOptionLabelFromRecordUsing(fn ($record) => $record->name.' · '.$record->registration)] : []),
            Select::make('year')->label('Ano da anuidade')
                ->options(array_combine($years, $years))
                ->default(max($thisYear, FeeSituation::startYear()))
                ->required()
                ->rule(fn (Get $get, ?AnnualFeePayment $record) => function (string $attribute, $value, \Closure $fail) use ($get, $record, $memberId) {
                    $member = $memberId($get);
                    if ($member && AnnualFeeWorkflow::alreadyPaid($member, (int) $value, $record?->id)) {
                        $fail('Este associado já tem pagamento confirmado para esse ano.');
                    }
                }),
            TextInput::make('amount')->label('Valor')->prefix('R$')->numeric()->minValue(0.01)->maxValue(99999)
                ->default(AnnualFee::amount())->required()
                ->helperText('1/10 do salário mínimo, sem centavos (Estatuto, Art. 46, f).'),
            DatePicker::make('paid_on')->label('Data do pagamento')->default(today())->maxDate(today())->required(),
            Select::make('method')->label('Forma de pagamento')->options(FeePaymentMethod::class)->default(FeePaymentMethod::Pix->value)->required()->native(false),
            FileUpload::make('receipt')->label('Comprovante (opcional)')
                ->disk(AnnualFeePayment::DISK)->directory(AnnualFeePayment::DIRECTORY)->visibility('private')
                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])->maxSize(5120)
                ->downloadable(false)->openable(false)->columnSpanFull(),
            Textarea::make('notes')->label('Observações')->rows(2)->maxLength(1000)->columnSpanFull(),
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components(static::formSchema());
    }

    public static function table(Table $table): Table
    {
        return static::paymentTable($table)
            ->columns([
                TextColumn::make('member.name')->label('Associado')->searchable()->weight('medium')
                    ->description(fn (AnnualFeePayment $record) => $record->member?->registration),
                ...static::paymentColumns(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Situação')->options(FeePaymentStatus::class),
                SelectFilter::make('year')->label('Ano')
                    ->options(fn () => AnnualFeePayment::query()->distinct()->orderByDesc('year')->pluck('year', 'year')->all()),
            ]);
    }

    /** Colunas comuns à lista de anuidades e ao gerenciador na ficha do associado. */
    public static function paymentColumns(): array
    {
        return [
            TextColumn::make('year')->label('Ano')->sortable(),
            TextColumn::make('amount')->label('Valor')->state(fn (AnnualFeePayment $record) => $record->amountText()),
            TextColumn::make('paid_on')->label('Pago em')->date('d/m/Y')->sortable()
                ->description(fn (AnnualFeePayment $record) => $record->method?->getLabel()),
            // Situação + origem (associado ou tesouraria); recusado mostra o motivo; quem conferiu fica na dica.
            TextColumn::make('status')->label('Situação')->badge()
                ->description(fn (AnnualFeePayment $record) => $record->status === FeePaymentStatus::Recusado && filled($record->review_note)
                    ? $record->review_note
                    : ($record->sent_by_member ? 'Enviado pelo associado' : 'Lançado pela tesouraria'))
                ->tooltip(fn (AnnualFeePayment $record) => $record->reviewer ? 'Conferido por '.$record->reviewer->name.' em '.$record->reviewed_at?->format('d/m/Y H:i') : null)
                ->wrap(),
        ];
    }

    /** Ordem, ações de conferência e edição, para a lista e para a ficha do associado. */
    public static function paymentTable(Table $table): Table
    {
        $manages = fn () => auth()->user() instanceof User && auth()->user()->managesMembers();
        $workflow = fn () => app(AnnualFeeWorkflow::class);

        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('member', 'reviewer'))
            ->defaultSort(fn (Builder $query) => $query->orderByRaw("case when status = 'pendente' then 0 else 1 end")->orderByDesc('created_at'))
            ->emptyStateHeading('Nenhum pagamento registrado')
            ->recordActions([
                Action::make('receipt')->label('Abrir comprovante')->icon(Heroicon::OutlinedPaperClip)->color('gray')->iconButton()
                    ->visible(fn (AnnualFeePayment $record) => filled($record->receipt))
                    ->url(fn (AnnualFeePayment $record) => route('panel.fee-receipt', $record), shouldOpenInNewTab: true),
                Action::make('confirm')->label('Confirmar')->icon(Heroicon::OutlinedCheckCircle)->color('success')
                    ->visible(fn (AnnualFeePayment $record) => $manages() && $record->status === FeePaymentStatus::Pendente)
                    ->modalHeading('Confirmar pagamento')
                    ->modalDescription(fn (AnnualFeePayment $record) => "Anuidade {$record->year} de {$record->member?->name}: {$record->amountText()}, pago em {$record->paid_on->format('d/m/Y')}. Confira o valor no extrato antes de confirmar. O associado recebe um e-mail.")
                    ->schema([Textarea::make('note')->label('Observação (opcional)')->rows(2)->maxLength(1000)])
                    ->action(function (AnnualFeePayment $record, array $data, Action $action) use ($workflow) {
                        if (AnnualFeeWorkflow::alreadyPaid($record->member_id, $record->year, $record->id)) {
                            Notification::make()->title('Esse ano já tem pagamento confirmado')->body('Recuse este comprovante com o motivo.')->danger()->send();
                            $action->halt();
                        }
                        $workflow()->confirm($record, auth()->user(), $data['note'] ?? null);
                        Notification::make()->title('Pagamento confirmado')->success()->send();
                    }),
                Action::make('refuse')->label('Recusar')->icon(Heroicon::OutlinedXCircle)->color('danger')
                    ->visible(fn (AnnualFeePayment $record) => $manages() && $record->status === FeePaymentStatus::Pendente)
                    ->modalHeading('Recusar comprovante')
                    ->modalDescription('O associado recebe o motivo por e-mail e pode enviar outro comprovante.')
                    ->schema([Textarea::make('reason')->label('Motivo')->required()->rows(3)->maxLength(1000)])
                    ->action(function (AnnualFeePayment $record, array $data) use ($workflow) {
                        $workflow()->refuse($record, auth()->user(), $data['reason']);
                        Notification::make()->title('Comprovante recusado')->send();
                    }),
                ActionGroup::make([
                    EditAction::make()->modalWidth(Width::ThreeExtraLarge),
                    DeleteAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageAnnualFeePayments::route('/')];
    }
}
