<?php

namespace App\Filament\Resources\GalleryAlbums\Pages;

use App\Filament\Resources\GalleryAlbums\GalleryAlbumResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGalleryAlbum extends CreateRecord
{
    protected static string $resource = GalleryAlbumResource::class;

    /** Depois de criar, vai para a edição, onde as fotos são enviadas. */
    protected function getRedirectUrl(): string
    {
        return GalleryAlbumResource::getUrl('edit', ['record' => $this->getRecord()]);
    }
}
