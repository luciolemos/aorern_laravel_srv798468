<?php

namespace App\Filament\Resources\AnnualFeePayments\Pages;

use App\Enums\FeePaymentStatus;
use App\Filament\Resources\AnnualFeePayments\AnnualFeePaymentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Enums\Width;

class ManageAnnualFeePayments extends ManageRecords
{
    protected static string $resource = AnnualFeePaymentResource::class;

    protected ?string $subheading = 'Comprovantes enviados pelos associados e pagamentos recebidos pela tesouraria. Só o confirmado conta para a situação.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Lançar pagamento')->modalWidth(Width::ThreeExtraLarge)
                ->modalDescription('Pagamento recebido pela tesouraria: entra já confirmado.')
                ->mutateDataUsing(fn (array $data) => static::asConfirmed($data)),
        ];
    }

    /** Lançamento da tesouraria: entra confirmado, em nome de quem lançou. */
    public static function asConfirmed(array $data): array
    {
        return $data + ['status' => FeePaymentStatus::Confirmado, 'sent_by_member' => false, 'reviewed_by' => auth()->id(), 'reviewed_at' => now()];
    }
}
