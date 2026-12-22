<?php

namespace App\Http\Controllers\Site;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMembershipApplicationRequest;
use App\Models\MembershipApplication;
use App\Services\MembershipWorkflow;
use App\Support\Cpf;
use App\Support\UploadedImage;
use DomainException;
use App\Support\Municipalities;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;

/**
 * Pedido de filiação pelo site e acompanhamento sem conta (e-mail + CPF, guardado na sessão).
 */
class MembershipController extends Controller
{
    private const SESSION_KEY = 'membership_application_id';

    public function create(): View
    {
        return view('site.membership.create');
    }

    public function store(StoreMembershipApplicationRequest $request, MembershipWorkflow $workflow): RedirectResponse
    {
        $data = $request->safe()->except(['password', 'password_confirmation', 'photo', 'npor_proof', 'identity', 'terms', 'annual_fee', 'npor_16bi', 'website']);

        $photo = $request->file('photo')->store('uploads/filiacao', 'site');
        $photo = UploadedImage::optimize($photo, 480, 480, true);

        $folder = 'filiacao/'.now()->format('Y/m').'/'.Str::random(16);
        // O nome do arquivo diz de qual campo ele veio; o painel mostra o rótulo (MembershipApplication::documentKind).
        $documents = collect($request->file('npor_proof'))
            ->map(fn (UploadedFile $file) => $file->storeAs($folder, $this->safeName($file, 'comprovante-npor'), 'private'))
            ->merge(collect($request->file('identity', []))
                ->map(fn (UploadedFile $file) => $file->storeAs($folder, $this->safeName($file, 'identidade'), 'private')))
            ->values()->all();

        $application = MembershipApplication::create($data + [
            'password' => Hash::make($request->input('password')),
            'photo' => $photo,
            'documents' => $documents,
            'terms_accepted_at' => now(),
            'annual_fee_acknowledged_at' => now(),
            'npor_declared_at' => now(),
            'status' => ApplicationStatus::Pendente,
        ]);

        $workflow->submitted($application);
        $request->session()->put(self::SESSION_KEY, $application->id);

        return to_route('membership.status')->with('status', 'Pedido enviado! Você receberá a resposta da secretaria por e-mail.')
            ->with('analytics_lead', 'filiacao');
    }

    public function status(Request $request): View
    {
        $application = MembershipApplication::find($request->session()->get(self::SESSION_KEY));

        return view('site.membership.status', ['application' => $application]);
    }

    public function lookup(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'cpf' => ['required', 'string'],
        ]);

        $application = MembershipApplication::where('email', mb_strtolower(trim($data['email'])))
            ->where('cpf', Cpf::digits($data['cpf']))
            ->latest()->first();

        if (! $application) {
            return back()->withInput()->withErrors(['email' => 'Não encontramos pedido com este e-mail e CPF.']);
        }

        $request->session()->put(self::SESSION_KEY, $application->id);

        return to_route('membership.status');
    }

    public function complement(Request $request, MembershipWorkflow $workflow): RedirectResponse
    {
        $application = MembershipApplication::findOrFail($request->session()->get(self::SESSION_KEY));

        $request->validate([
            'note' => ['nullable', 'string', 'max:2000', 'required_without:documents'],
            'documents' => ['nullable', 'array', 'max:6'],
            'documents.*' => [File::types(['pdf', 'jpg', 'jpeg', 'png', 'webp'])->max(8 * 1024)],
        ], ['note.required_without' => 'Escreva uma resposta ou envie um documento.']);

        $folder = dirname($application->documents[0] ?? 'filiacao/'.now()->format('Y/m').'/'.Str::random(16).'/x');
        $documents = collect($request->file('documents', []))
            ->map(fn (UploadedFile $file) => $file->storeAs($folder, $this->safeName($file), 'private'))
            ->values()->all();

        try {
            $workflow->complement($application, $request->input('note'), $documents);
        } catch (DomainException $e) {
            return back()->withErrors(['note' => $e->getMessage()]);
        }

        return to_route('membership.status')->with('status', 'Complementação enviada. A secretaria vai analisar de novo.');
    }

    public function cities(string $uf): JsonResponse
    {
        return response()->json(Municipalities::of($uf))->setMaxAge(86400)->setPublic();
    }

    private function safeName(UploadedFile $file, string $prefix = 'documento'): string
    {
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'arquivo';

        return $prefix.'-'.Str::limit($base, 60, '').'-'.Str::lower(Str::random(6)).'.'.$file->extension();
    }
}
