<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Área do associado: dados de contato, troca de senha e carteirinha digital.
 * Dados de cadastro (nome, CPF, NPOR, categoria) só a secretaria altera.
 */
class MemberAreaController extends Controller
{
    public function show(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $member = $user->member?->load('activeCard', 'boardMemberships.position', 'boardMemberships.term');

        return view('site.member.area', ['user' => $user, 'member' => $member]);
    }

    public function update(Request $request): RedirectResponse
    {
        $member = $request->user()->member;
        abort_unless($member, 404);

        $data = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['required', 'in:'.implode(',', config('site.states'))],
        ], [], ['phone' => 'telefone', 'city' => 'cidade', 'state' => 'UF']);

        $member->update(['phone' => preg_replace('/\D/', '', $data['phone'])] + $data);

        return back()->with('status', 'Dados atualizados.');
    }

    public function password(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [], ['current_password' => 'senha atual', 'password' => 'nova senha']);

        $request->user()->update(['password' => $data['password']]);

        return back()->with('status', 'Senha alterada.');
    }

    public function card(Request $request): View
    {
        $member = $request->user()->member?->load('activeCard');
        abort_unless($member?->activeCard, 404);

        return view('site.member.card', ['member' => $member, 'card' => $member->activeCard]);
    }
}
