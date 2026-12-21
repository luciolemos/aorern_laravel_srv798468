<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\MembershipApplication;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Abre um documento enviado na filiação (identidade, certificado de Aspirante, comprovantes). Ficam fora de public/
 * e só quem entra no painel consegue ver.
 */
class ApplicationDocumentController extends Controller
{
    public function __invoke(MembershipApplication $application, int $index): StreamedResponse
    {
        $user = auth()->user();
        abort_unless($user instanceof User && $user->canAccessPanel(Filament::getPanel('admin')), 403);

        $path = $application->documents[$index] ?? null;
        abort_if($path === null || ! Storage::disk('private')->exists($path), 404);

        return Storage::disk('private')->response($path, basename($path), [
            'Content-Disposition' => 'inline; filename="'.basename($path).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
