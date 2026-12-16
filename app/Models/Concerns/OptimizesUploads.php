<?php

namespace App\Models\Concerns;

use App\Support\UploadedImage;

/**
 * Ao salvar, cada imagem nova enviada pelo painel (uploads/...) é reduzida ao tamanho em
 * que o site a exibe e convertida para WebP (ver UploadedImage).
 *
 * O model declara: protected array $uploadSizes = ['photo' => [160, 160, true]];
 * ([largura, altura ou null, recorte quadrado]).
 */
trait OptimizesUploads
{
    public static function bootOptimizesUploads(): void
    {
        static::saving(function (self $model) {
            foreach ($model->uploadSizes as $column => [$width, $height, $square]) {
                $path = $model->getAttribute($column);

                if (filled($path) && $model->isDirty($column)) {
                    $model->setAttribute($column, UploadedImage::optimize($path, $width, $height, $square));
                }
            }
        });
    }

    /**
     * Otimiza as imagens que já estão salvas (comando site:optimize-uploads).
     *
     * @return int quantas imagens mudaram
     */
    public function optimizeStoredUploads(): int
    {
        $changed = 0;

        foreach ($this->uploadSizes as $column => [$width, $height, $square]) {
            $path = $this->getAttribute($column);

            if (filled($path)) {
                $new = UploadedImage::optimize($path, $width, $height, $square);

                if ($new !== $path) {
                    // Sem disparar o "saving" de novo; o arquivo antigo já foi apagado pelo otimizador.
                    $this->forceFill([$column => $new])->saveQuietly();
                    $changed++;
                }
            }
        }

        return $changed;
    }
}
