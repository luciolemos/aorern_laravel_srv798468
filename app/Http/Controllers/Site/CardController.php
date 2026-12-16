<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\DigitalCard;
use Illuminate\View\View;

/** Validação pública da carteirinha (QR code). Mostra só o necessário para conferir. */
class CardController extends Controller
{
    public function validate(string $token): View
    {
        $card = DigitalCard::with('member')->where('token', $token)->first();

        return view('site.card-validation', ['card' => $card]);
    }
}
