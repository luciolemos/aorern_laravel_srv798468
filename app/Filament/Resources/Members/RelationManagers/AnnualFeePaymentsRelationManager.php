<?php

namespace App\Filament\Resources\Members\RelationManagers;

use App\Filament\Resources\AnnualFeePayments\AnnualFeePaymentResource;
use App\Filament\Resources\AnnualFeePayments\Pages\ManageAnnualFeePayments;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/** Anuidades na ficha do associado: histórico, conferência dos comprovantes e lançamento da tesouraria. */
class AnnualFeePaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'annualFeePayments';

    protected static ?string $title = 'Anuidades';

    protected static ?string $modelLabel = 'pagamento de anuidade';

    public function isReadOnly(): bool
    {
        return false;
    }

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return true;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components(AnnualFeePaymentResource::formSchema(fn () => (int) $this->getOwnerRecord()->getKey()));
    }

    public function table(Table $table): Table
    {
        $manages = fn () => auth()->user() instanceof User && auth()->user()->managesMembers();

        return AnnualFeePaymentResource::paymentTable($table)
            ->columns(AnnualFeePaymentResource::paymentColumns())
            ->headerActions([
                CreateAction::make()->label('Lançar pagamento')->modalWidth(Width::ThreeExtraLarge)
                    ->visible($manages)
                    ->modalDescription('Pagamento recebido pela tesouraria: entra já confirmado.')
                    ->mutateDataUsing(fn (array $data) => ManageAnnualFeePayments::asConfirmed($data)),
            ]);
    }
}
