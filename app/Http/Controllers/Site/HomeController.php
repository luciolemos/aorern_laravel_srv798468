<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\BoardTerm;
use App\Models\GalleryAlbum;
use App\Models\Member;
use App\Models\Post;
use App\Models\Sponsor;
use App\Support\MilitaryDates;
use App\Enums\MemberStatus;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $posts = Post::published()->with('category')
            ->orderByDesc('is_featured')->latest('published_at')->take(3)->get();

        return view('site.home', [
            'posts' => $posts,
            'albums' => GalleryAlbum::published()->with('cover')->has('photos')->latest('event_date')->take(4)->get(),
            'sponsors' => config('site.show_sponsors') ? Sponsor::active()->orderBy('sort')->get() : collect(),
            'term' => BoardTerm::current()?->load(['memberships' => fn ($q) => $q->with('position', 'member')->take(6)]),
            'membersCount' => Member::where('status', MemberStatus::Ativo)->count(),
            'militaryDates' => MilitaryDates::upcoming(4),
        ]);
    }
}
