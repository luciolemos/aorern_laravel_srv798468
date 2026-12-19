<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Otimiza uma imagem enviada pelo painel (disco "site", pasta uploads/): reduz ao tamanho
 * em que o site a exibe e grava em WebP. Uma foto de depoimento de 480 KB em PNG vira ~5 KB.
 *
 * Se o servidor não tiver GD com WebP, ou a imagem não puder ser lida, devolve o caminho
 * original sem mexer em nada: o envio nunca falha por causa da otimização.
 */
class UploadedImage
{
    /** Acima disso (em pixels) a imagem não é aberta, para não estourar a memória do PHP. */
    private const MAX_PIXELS = 30_000_000;

    /**
     * @param  int|null  $height  com $square, o lado do quadrado é $width
     * @return string o novo caminho (.webp) ou o original
     */
    public static function optimize(string $path, int $width, ?int $height = null, bool $square = false): string
    {
        if (! str_starts_with($path, 'uploads/') || str_contains($path, '..') || ! function_exists('imagewebp')) {
            return $path;
        }

        $disk = Storage::disk('site');

        try {
            $bytes = $disk->get($path);
            $info = $bytes === null ? false : getimagesizefromstring($bytes);

            if ($info === false || $info[0] * $info[1] > self::MAX_PIXELS) {
                return $path;
            }

            [$srcW, $srcH] = $info;
            $srcX = $srcY = 0;

            if ($square) {
                $side = min($srcW, $srcH);
                $srcX = intdiv($srcW - $side, 2);
                $srcY = intdiv($srcH - $side, 2);
                $srcW = $srcH = $side;
                $height = $width;
            }

            $scale = min(1, $width / $srcW, ($height ?? PHP_INT_MAX) / $srcH);
            $dstW = max(1, (int) round($srcW * $scale));
            $dstH = max(1, (int) round($srcH * $scale));

            // Já é WebP, já está no tamanho e (se pedido) já é quadrada: nada a fazer.
            if ($info[2] === IMAGETYPE_WEBP && $scale >= 1 && $srcX === 0 && $srcY === 0) {
                return $path;
            }

            $source = imagecreatefromstring($bytes);
            if ($source === false) {
                return $path;
            }

            $target = imagecreatetruecolor($dstW, $dstH);
            imagealphablending($target, false);
            imagesavealpha($target, true);
            imagefill($target, 0, 0, imagecolorallocatealpha($target, 0, 0, 0, 127));
            imagecopyresampled($target, $source, 0, 0, $srcX, $srcY, $dstW, $dstH, $srcW, $srcH);

            ob_start();
            imagewebp($target, null, 82);
            $webp = (string) ob_get_clean();

            imagedestroy($source);
            imagedestroy($target);

            if ($webp === '') {
                return $path;
            }

            $newPath = dirname($path).'/'.Str::beforeLast(basename($path), '.').'.webp';
            if ($newPath === $path || $disk->exists($newPath)) {
                $newPath = dirname($path).'/'.Str::random(40).'.webp';
            }

            $disk->put($newPath, $webp);
            $disk->delete($path);

            return $newPath;
        } catch (Throwable $e) {
            report($e);

            return $path;
        }
    }
}
