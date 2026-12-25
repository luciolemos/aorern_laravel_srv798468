<?php

namespace App\Http\Middleware;

use App\Models\MemberVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Área do associado: anota o dia em que o associado a usou (relatório "Acessos dos associados").
 * Uma vez por dia e por sessão, para não consultar o banco a cada página. Conta também quem volta
 * pelo "Lembrar de mim", sem novo login.
 */
class RecordMemberVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $memberId = $request->user()?->member?->id;
        $mark = $memberId.'@'.now()->toDateString();

        if ($memberId && $request->session()->get('member_visit') !== $mark) {
            MemberVisit::recordToday($memberId);
            $request->session()->put('member_visit', $mark);
        }

        return $next($request);
    }
}
