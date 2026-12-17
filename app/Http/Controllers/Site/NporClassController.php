<?php

namespace App\Http\Controllers\Site;

use App\Enums\MemberStatus;
use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\NporClass;
use Illuminate\View\View;

/**
 * Turmas do NPOR: linha do tempo por ano de formação. Junta as turmas cadastradas no painel
 * com os anos dos associados ativos. Só mostra quantos associados há por turma, nunca os nomes.
 */
class NporClassController extends Controller
{
    public function index(): View
    {
        $counts = Member::query()
            ->where('status', MemberStatus::Ativo)
            ->whereNotNull('npor_year')
            ->selectRaw('npor_year, count(*) as total')
            ->groupBy('npor_year')
            ->pluck('total', 'npor_year');

        $classes = NporClass::query()->with('album')->get()->keyBy('year');
        $hidden = $classes->where('is_published', false)->keys();

        $years = $counts->keys()->merge($classes->keys())->unique()
            ->reject(fn ($year) => $hidden->contains($year))
            ->sortDesc()->values();

        $turmas = $years->map(fn ($year) => [
            'year' => (string) $year,
            'class' => $classes->get($year),
            'members' => (int) ($counts[$year] ?? 0),
        ]);

        return view('site.npor-classes', [
            'turmas' => $turmas,
            'decades' => $turmas->groupBy(fn ($t) => intdiv((int) $t['year'], 10) * 10),
            'totalMembers' => $turmas->sum('members'),
        ]);
    }
}
