<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Apaga a imagem trocada ou do item apagado, se ela veio do painel (uploads/...).
 * Imagens do projeto (images/..., no git) nunca são apagadas.
 *
 * O arquivo só é apagado depois que o banco confirma a gravação: se o salvamento for
 * desfeito (rollback), o registro continua apontando para uma imagem que ainda existe.
 *
 * O model declara: protected array $uploadColumns = ['image'];
 * Para guardar um arquivo que outro registro ainda usa, o model sobrescreve keepsUpload().
 */
trait DeletesReplacedUploads
{
    public static function bootDeletesReplacedUploads(): void
    {
        static::updated(function (self $model) {
            foreach ($model->uploadColumns as $column) {
                if ($model->wasChanged($column)) {
                    $old = $model->getOriginal($column);
                    DB::afterCommit(fn () => static::deleteUpload($old));
                }
            }
        });

        static::deleted(function (self $model) {
            foreach ($model->uploadColumns as $column) {
                $path = $model->getAttribute($column);
                DB::afterCommit(fn () => static::deleteUpload($path));
            }
        });
    }

    protected static function deleteUpload(?string $path): void
    {
        if (filled($path) && str_starts_with($path, 'uploads/') && ! str_contains($path, '..') && ! static::keepsUpload($path)) {
            Storage::disk('site')->delete($path);
        }
    }

    /** Arquivo ainda usado por outro registro: não é apagado. */
    protected static function keepsUpload(string $path): bool
    {
        return false;
    }
}
