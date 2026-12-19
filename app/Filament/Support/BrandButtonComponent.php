<?php

namespace App\Filament\Support;

use Filament\Support\Facades\FilamentColor;
use Filament\Support\View\Components\ButtonComponent;

/**
 * Botão primário sólido sempre no verde-oliva da marca (600) com texto branco.
 *
 * O Filament escolhe o tom do botão priorizando texto escuro; com o oliva isso dava
 * um botão verde-claro (tom 400). Branco sobre o 600 tem contraste AA (≈ 5,8:1).
 */
class BrandButtonComponent extends ButtonComponent
{
    public function getColorMap(array $color): array
    {
        if ($this->isOutlined || $color !== FilamentColor::getColor('primary')) {
            return parent::getColorMap($color);
        }

        // Texto "0" = branco (ColorManager).
        return [
            'bg' => 600, 'hover:bg' => 700,
            'dark:bg' => 600, 'dark:hover:bg' => 500,
            'text' => 0, 'hover:text' => 0, 'dark:text' => 0, 'dark:hover:text' => 0,
        ];
    }
}
