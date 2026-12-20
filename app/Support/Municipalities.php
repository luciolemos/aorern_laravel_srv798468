<?php

namespace App\Support;

/** Municípios por UF (IBGE), de resources/data/municipios.json. */
class Municipalities
{
    private static ?array $all = null;

    /** @return list<string> */
    public static function of(?string $uf): array
    {
        self::$all ??= json_decode(file_get_contents(resource_path('data/municipios.json')), true);

        return self::$all[strtoupper((string) $uf)] ?? [];
    }

    /**
     * Opções para um Select de cidade: as da UF, mais o valor já gravado se ele não estiver
     * na lista (cadastros antigos digitados à mão não somem do campo).
     *
     * @return array<string, string>
     */
    public static function options(?string $uf, ?string $current = null): array
    {
        $names = self::of($uf);
        if (filled($current) && ! in_array($current, $names, true)) {
            array_unshift($names, $current);
        }

        return array_combine($names, $names) ?: [];
    }
}
