<?php

namespace App\Support;

use GdImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Nivela a logo de um patrocinador enviada pelo painel, para todas ficarem do mesmo tamanho no site:
 *
 * 1. fundo de cor sólida (branco, cinza, preto...) vira transparente, a partir das bordas, e também
 *    no miolo das letras (áreas pequenas da mesma cor presas dentro do desenho);
 * 2. as margens vazias são recortadas;
 * 3. a logo vai para uma moldura de 600 × 300 com fundo transparente, ajustada pelo peso visual
 *    (área): uma logo larga fica mais baixa e uma quadrada maior, e lado a lado parecem do mesmo tamanho.
 *
 * Fundo de foto, degradê ou textura não é removido (os cantos não são da mesma cor). Halo de um
 * recorte malfeito também não: limpar isso automaticamente estragaria as bordas suaves de outras logos.
 *
 * Como o UploadedImage, nunca faz o envio falhar: se algo der errado, devolve o caminho original.
 */
class SponsorLogo
{
    public const WIDTH = 600;

    public const HEIGHT = 300;

    /** Maior espaço que a logo ocupa dentro da moldura. */
    private const MAX_W = 540;

    private const MAX_H = 230;

    /** Área-alvo (px²): uma logo 2:1 fica com ~352 × 176. */
    private const AREA = 62_000;

    /** Logo pequena é ampliada no máximo isso, para não ficar borrada. */
    private const MAX_UPSCALE = 2.0;

    /** Antes de tratar, a imagem é reduzida a no máximo isso (o tratamento é pixel a pixel). */
    private const WORK_W = 1600;

    private const WORK_H = 800;

    /** Distância de cor (0–441) até a qual um pixel conta como fundo. */
    private const TOLERANCE = 40;

    private const MAX_PIXELS = 30_000_000;

    public static function normalize(string $path): string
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

            $source = imagecreatefromstring($bytes);
            if ($source === false) {
                return $path;
            }

            $image = static::workingCopy($source);
            static::removeSolidBackground($image);
            $box = static::visibleBox($image);
            if ($box === null) {
                return $path;
            }

            $webp = static::place($image, ...$box);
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

    /** Cópia em true color com transparência, reduzida ao tamanho de trabalho. */
    private static function workingCopy(GdImage $source): GdImage
    {
        $w = imagesx($source);
        $h = imagesy($source);
        $scale = min(1, self::WORK_W / $w, self::WORK_H / $h);
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));

        $image = imagecreatetruecolor($nw, $nh);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        imagefill($image, 0, 0, imagecolorallocatealpha($image, 0, 0, 0, 127));
        imagecopyresampled($image, $source, 0, 0, 0, 0, $nw, $nh, $w, $h);

        return $image;
    }

    /**
     * Se os quatro cantos são opacos e da mesma cor, apaga essa cor a partir das bordas (como o balde
     * de tinta). Depois apaga também a mesma cor presa dentro do desenho, como o miolo do "a" ou do "B",
     * mas só em áreas pequenas (até 3% da imagem): uma área grande da mesma cor pode ser parte da logo.
     * A franja de transição ao lado do fundo apagado ganha transparência parcial, para não sobrar contorno.
     */
    private static function removeSolidBackground(GdImage $image): void
    {
        $w = imagesx($image);
        $h = imagesy($image);
        $corners = array_map(fn ($p) => static::rgba($image, ...$p), [[0, 0], [$w - 1, 0], [0, $h - 1], [$w - 1, $h - 1]]);

        foreach ($corners as $c) {
            if ($c[3] > 10 || static::distance($c, $corners[0]) > self::TOLERANCE) {
                return;
            }
        }

        $bg = [
            array_sum(array_column($corners, 0)) / 4,
            array_sum(array_column($corners, 1)) / 4,
            array_sum(array_column($corners, 2)) / 4,
        ];
        $isBackground = fn (array $c) => $c[3] === 127 || static::distance($c, $bg) <= self::TOLERANCE;
        $clear = imagecolorallocatealpha($image, 0, 0, 0, 127);
        $seen = str_repeat("\0", $w * $h);
        $edge = [];

        // Percorre a área de fundo ligada às sementes; devolve os pixels dela e a franja em volta.
        $fill = function (array $stack) use ($image, $w, $h, $isBackground, &$seen): array {
            $area = [];
            $border = [];
            while ($stack) {
                $i = array_pop($stack);
                if ($seen[$i] !== "\0") {
                    continue;
                }
                $c = static::rgba($image, $i % $w, intdiv($i, $w));
                if (! $isBackground($c)) {
                    $border[$i] = $c;

                    continue;
                }
                $seen[$i] = "\1";
                $area[] = $i;
                $x = $i % $w;
                if ($x > 0) {
                    $stack[] = $i - 1;
                }
                if ($x < $w - 1) {
                    $stack[] = $i + 1;
                }
                if ($i >= $w) {
                    $stack[] = $i - $w;
                }
                if ($i < ($h - 1) * $w) {
                    $stack[] = $i + $w;
                }
            }

            return [$area, $border];
        };
        $erase = function (array $area, array $border) use ($image, $w, $clear, &$edge): void {
            foreach ($area as $i) {
                imagesetpixel($image, $i % $w, intdiv($i, $w), $clear);
            }
            $edge += $border;
        };

        // 1. Fundo ligado às bordas.
        $seeds = [];
        for ($x = 0; $x < $w; $x++) {
            $seeds[] = $x;
            $seeds[] = ($h - 1) * $w + $x;
        }
        for ($y = 0; $y < $h; $y++) {
            $seeds[] = $y * $w;
            $seeds[] = $y * $w + $w - 1;
        }
        $erase(...$fill($seeds));

        // 2. A mesma cor presa dentro do desenho, em áreas pequenas.
        $limit = (int) ($w * $h * 0.03);
        for ($i = 0, $n = $w * $h; $i < $n; $i++) {
            if ($seen[$i] !== "\0" || ! $isBackground(static::rgba($image, $i % $w, intdiv($i, $w)))) {
                continue;
            }
            [$area, $border] = $fill([$i]);
            if (count($area) <= $limit) {
                $erase($area, $border);
            }
        }

        // Franja: quanto mais perto da cor do fundo, mais transparente.
        foreach ($edge as $i => $c) {
            $d = static::distance($c, $bg);
            $keep = min(1, ($d - self::TOLERANCE) / (1.5 * self::TOLERANCE));
            if ($keep < 1) {
                $alpha = (int) round(127 - (127 - $c[3]) * $keep);
                imagesetpixel($image, $i % $w, intdiv($i, $w), imagecolorallocatealpha($image, $c[0], $c[1], $c[2], $alpha));
            }
        }
    }

    /**
     * Retângulo com o que aparece (opacidade acima de ~15%): [x, y, largura, altura]. Sem fundo
     * transparente, é a imagem inteira.
     *
     * @return array{0:int,1:int,2:int,3:int}|null
     */
    private static function visibleBox(GdImage $image): ?array
    {
        $w = imagesx($image);
        $h = imagesy($image);
        $minX = $w;
        $minY = $h;
        $maxX = $maxY = -1;

        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                if (((imagecolorat($image, $x, $y) >> 24) & 0x7F) < 108) {
                    $minX = min($minX, $x);
                    $maxX = max($maxX, $x);
                    $minY = min($minY, $y);
                    $maxY = max($maxY, $y);
                }
            }
        }

        return $maxX < 0 ? null : [$minX, $minY, $maxX - $minX + 1, $maxY - $minY + 1];
    }

    /** Coloca o recorte no centro da moldura, no tamanho pelo peso visual, e devolve o WebP. */
    private static function place(GdImage $image, int $x, int $y, int $w, int $h): string
    {
        $ratio = $w / $h;
        $height = sqrt(self::AREA / $ratio);
        $width = $height * $ratio;
        $fit = min(1, self::MAX_W / $width, self::MAX_H / $height, (self::MAX_UPSCALE * $w) / $width);
        $width = max(1, (int) round($width * $fit));
        $height = max(1, (int) round($height * $fit));

        $canvas = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 0, 0, 0, 127));
        imagecopyresampled($canvas, $image, intdiv(self::WIDTH - $width, 2), intdiv(self::HEIGHT - $height, 2), $x, $y, $width, $height, $w, $h);

        ob_start();
        imagewebp($canvas, null, 90);

        return (string) ob_get_clean();
    }

    /** @return array{0:int,1:int,2:int,3:int} r, g, b, alfa (0 opaco, 127 transparente) */
    private static function rgba(GdImage $image, int $x, int $y): array
    {
        $c = imagecolorat($image, $x, $y);

        return [($c >> 16) & 0xFF, ($c >> 8) & 0xFF, $c & 0xFF, ($c >> 24) & 0x7F];
    }

    private static function distance(array $a, array $b): float
    {
        return sqrt(($a[0] - $b[0]) ** 2 + ($a[1] - $b[1]) ** 2 + ($a[2] - $b[2]) ** 2);
    }
}
