<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\DigitalCard;
use App\Models\Member;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * Carteirinha como o associado a vê, para a equipe conferir pelo painel (aberta num iframe do modal).
 * Fica fora do Filament para usar o CSS do site, o mesmo da área do associado.
 */
class CardPreviewController extends Controller
{
    /** Uma carteirinha já emitida, com os dados gravados na emissão. */
    public function card(DigitalCard $card): View
    {
        $this->authorizeStaff();

        return $this->page($card->snapshot ?? [], $card->code, $card->issued_at, $card->valid_until, $card->validationUrl());
    }

    /** "Como vai ficar": os dados e a foto atuais do associado, antes de emitir. */
    public function draft(Request $request, Member $member): View
    {
        $this->authorizeStaff();

        $validUntil = (filled($request->query('validade')) ? rescue(fn () => Carbon::parse($request->query('validade')), null, false) : null)
            ?? now()->addYears(2)->endOfYear();
        $next = DigitalCard::formatNumber((int) DigitalCard::query()->max('number') + 1);
        $photo = $member->photo;
        $photoUrl = filled($photo) && Storage::disk('site')->exists($photo) ? Storage::disk('site')->url($photo) : null;

        return $this->page(['photo' => null] + DigitalCard::snapshotOf($member), $next, now(), $validUntil, null, $photoUrl);
    }

    private function page(array $s, ?string $code, $issuedAt, $validUntil, ?string $qrUrl, ?string $photoUrl = null): View
    {
        return view('panel.card-preview', compact('s', 'code', 'issuedAt', 'validUntil', 'qrUrl', 'photoUrl'));
    }

    private function authorizeStaff(): void
    {
        $user = auth()->user();
        abort_unless($user instanceof User && $user->canAccessPanel(Filament::getPanel('admin')), 403);
    }
}
