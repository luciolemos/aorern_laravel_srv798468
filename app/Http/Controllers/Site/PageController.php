<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BoardTerm;
use App\Enums\BoardTermStatus;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('site.about');
    }

    public function board(): View
    {
        $term = BoardTerm::current();

        return view('site.board', [
            'term' => $term?->load(['memberships' => fn ($q) => $q->with('position', 'member')]),
            'past' => BoardTerm::where('status', BoardTermStatus::Archived)->latest('starts_on')->get(),
        ]);
    }

    public function privacy(): View
    {
        return view('site.privacy');
    }

    public function terms(): View
    {
        return view('site.terms');
    }
}
