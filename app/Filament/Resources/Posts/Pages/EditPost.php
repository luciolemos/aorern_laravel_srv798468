<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Enums\PostStatus;
use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')->label('Ver no site')->icon(Heroicon::OutlinedEye)->color('gray')
                ->url(fn (Post $record) => route('news.show', $record->slug), shouldOpenInNewTab: true)
                ->visible(fn (Post $record) => $record->status === PostStatus::Published),
            DeleteAction::make(),
        ];
    }
}
