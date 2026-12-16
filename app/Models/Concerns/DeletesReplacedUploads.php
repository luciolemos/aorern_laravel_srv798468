<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

/**
 * Apaga a imagem trocada ou do item apagado, se ela veio do painel (uploads/...).
 * Imagens do projeto (images/..., no git) nunca são apagadas.
 *
 * O model declara: protected array $uploadColumns = ['image'];
 */
trait DeletesReplacedUploads
{
    public static function bootDeletesReplacedUploads(): void
    {
        static::updated(function (self $model) {
            foreach ($model->uploadColumns as $column) {
                if ($model->wasChanged($column)) {
                    static::deleteUpload($model->getOriginal($column));
                }
            }
        });

        static::deleted(function (self $model) {
            foreach ($model->uploadColumns as $column) {
                static::deleteUpload($model->getAttribute($column));
            }
        });
    }

    protected static function deleteUpload(?string $path): void
    {
        if (filled($path) && str_starts_with($path, 'uploads/') && ! str_contains($path, '..')) {
            Storage::disk('site')->delete($path);
        }
    }
}
