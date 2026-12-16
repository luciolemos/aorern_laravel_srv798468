<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Login da área do associado. Quem tem perfil de painel é mandado para /painel,
 * onde o Filament pede a verificação em duas etapas.
 */
class AuthController extends Controller
{
    public function create(): View
    {
        return view('site.auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials + ['is_active' => true], $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'E-mail ou senha incorretos.']);
        }

        $request->session()->regenerate();

        if (Auth::user()->role?->canAccessPanel()) {
            // O painel tem login próprio, com 2FA: sai daqui e entra por lá.
            Auth::logout();

            return redirect('/painel/login')->with('status', 'Equipe da diretoria: entre pelo painel.');
        }

        return redirect()->intended(route('member.area'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }
}
