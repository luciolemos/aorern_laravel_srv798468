<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\AnnualFeePayment;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Abre o comprovante de uma anuidade. Fica fora de public/ e só quem entra no painel consegue ver. */
class FeeReceiptController extends Controller
{
    public function __invoke(AnnualFeePayment $payment): StreamedResponse
    {
        $user = auth()->user();
        abort_unless($user instanceof User && $user->canAccessPanel(Filament::getPanel('admin')), 403);
        abort_if(blank($payment->receipt) || ! Storage::disk(AnnualFeePayment::DISK)->exists($payment->receipt), 404);

        $name = 'anuidade-'.$payment->year.'-'.$payment->member?->registration.'.'.pathinfo($payment->receipt, PATHINFO_EXTENSION);

        return Storage::disk(AnnualFeePayment::DISK)->response($payment->receipt, $name, [
            'Content-Disposition' => 'inline; filename="'.$name.'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
