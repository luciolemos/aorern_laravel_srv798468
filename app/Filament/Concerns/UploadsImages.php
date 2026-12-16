<?php

namespace App\Filament\Concerns;

use Filament\Forms\Components\FileUpload;

/** Campo de imagem padrão: disco "site", pasta uploads/<pasta>, até 4 MB. */
trait UploadsImages
{
    protected static function imageUpload(string $field, string $label, string $directory): FileUpload
    {
        return FileUpload::make($field)
            ->label($label)
            ->image()
            ->disk('site')
            ->directory('uploads/'.$directory)
            ->visibility('public')
            ->acceptedFileTypes(['image/webp', 'image/jpeg', 'image/png'])
            ->maxSize(4096);
    }
}
