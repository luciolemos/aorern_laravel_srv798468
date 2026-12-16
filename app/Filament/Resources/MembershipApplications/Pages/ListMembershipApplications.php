<?php

namespace App\Filament\Resources\MembershipApplications\Pages;

use App\Enums\ApplicationStatus;
use App\Filament\Resources\MembershipApplications\MembershipApplicationResource;
use App\Models\MembershipApplication;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListMembershipApplications extends ListRecords
{
    protected static string $resource = MembershipApplicationResource::class;

    public function getTabs(): array
    {
        return [
            'abertas' => Tab::make('Em análise')
                ->badge(MembershipApplication::open()->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', ApplicationStatus::open())),
            'aprovadas' => Tab::make('Aprovadas')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ApplicationStatus::Aprovada)),
            'rejeitadas' => Tab::make('Rejeitadas')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ApplicationStatus::Rejeitada)),
            'todas' => Tab::make('Todas'),
        ];
    }
}
