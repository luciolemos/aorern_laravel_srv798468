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
            ->maxSize(4096)
            // Campo de um arquivo só: se a foto antiga não sair do estado ao trocar (aba
            // aberta há tempo, remoção que não chegou ao servidor), o Filament salvaria a
            // primeira da lista, a antiga. Aqui fica sempre só a última enviada.
            ->afterStateUpdated(function (FileUpload $component): void {
                $files = $component->getRawState();

                if (! $component->isMultiple() && is_array($files) && count($files) > 1) {
                    $component->rawState(array_slice($files, -1, 1, preserve_keys: true));
                }
            });
    }
}
