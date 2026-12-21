<?php

namespace App\Http\Controllers\Site;

use App\Enums\DocumentVisibility;
use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Entrega o arquivo de um documento, conferindo a visibilidade (Document::isViewableBy).
 * Documento só de associados pede login a quem não entrou; oculto responde 404 a quem não é da equipe.
 */
class DocumentFileController extends Controller
{
    public function __invoke(Request $request, Document $document): StreamedResponse|RedirectResponse
    {
        abort_if(blank($document->file) || ! Storage::disk(Document::DISK)->exists($document->file), 404);

        if (! $document->isViewableBy($request->user())) {
            if ($document->visibility === DocumentVisibility::Members) {
                return $request->user()
                    ? abort(403, 'Este documento é só para associados ativos.')
                    : redirect()->guest(route('login'))->with('status', 'Entre na área do associado para abrir este documento.');
            }

            abort(404);
        }

        $public = $document->visibility === DocumentVisibility::Public;

        return Storage::disk(Document::DISK)->response($document->file, $document->downloadName(), [
            'Content-Disposition' => 'inline; filename="'.$document->downloadName().'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => $public ? 'public, max-age=3600' : 'private, no-store',
            ...($public ? [] : ['X-Robots-Tag' => 'noindex']),
        ]);
    }
}
