<?php

namespace App\Filament\Widgets;

use App\Enums\MemberStatus;
use App\Enums\PostStatus;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\Members\MemberResource;
use App\Filament\Resources\MembershipApplications\MembershipApplicationResource;
use App\Filament\Resources\Posts\PostResource;
use App\Models\ContactMessage;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\Post;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Resumo do início do painel: o que pede ação agora. */
class OverviewStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $open = MembershipApplication::open()->count();
        $review = Post::where('status', PostStatus::InReview)->count();
        $unread = ContactMessage::whereNull('read_at')->count();

        return [
            Stat::make('Filiações em análise', $open)
                ->description($open ? 'Aguardando a secretaria' : 'Nenhum pedido em aberto')
                ->icon(Heroicon::OutlinedInboxArrowDown)
                ->color($open ? 'warning' : 'gray')
                ->url(MembershipApplicationResource::getUrl()),
            Stat::make('Associados ativos', Member::where('status', MemberStatus::Ativo)->count())
                ->description(Member::where('joined_on', '>=', now()->startOfYear())->count().' entraram este ano')
                ->icon(Heroicon::OutlinedUserGroup)
                ->url(MemberResource::getUrl()),
            Stat::make('Notícias em revisão', $review)
                ->description(Post::published()->where('published_at', '>=', now()->subDays(30))->count().' publicadas nos últimos 30 dias')
                ->icon(Heroicon::OutlinedNewspaper)
                ->color($review ? 'warning' : 'gray')
                ->url(PostResource::getUrl()),
            Stat::make('Mensagens não lidas', $unread)
                ->icon(Heroicon::OutlinedEnvelope)
                ->color($unread ? 'warning' : 'gray')
                ->url(ContactMessageResource::getUrl()),
        ];
    }
}
