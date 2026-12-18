<?php

namespace App\Models\Concerns;

/**
 * Grava nomes de pessoas em MAIÚSCULAS (padrão militar), com os espaços normalizados.
 * Maiúsculas em vez de "Primeira Maiúscula" evitam erros com abreviações (L. LEMOS),
 * partículas (DA, DOS) e apóstrofos (D'ÁVILA).
 *
 * O model declara: protected array $uppercaseColumns = ['name', 'war_name'];
 */
trait UppercasesNames
{
    public static function bootUppercasesNames(): void
    {
        static::saving(function (self $model) {
            foreach ($model->uppercaseColumns as $column) {
                $value = $model->getAttribute($column);

                if (is_string($value)) {
                    $value = trim(preg_replace('/\s+/u', ' ', $value));
                    $model->setAttribute($column, $value === '' ? null : mb_strtoupper($value, 'UTF-8'));
                }
            }
        });
    }
}
