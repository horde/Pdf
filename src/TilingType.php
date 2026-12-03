<?php

declare(strict_types=1);

namespace Horde\Pdf;

/**
 * Tiling pattern cell spacing strategies (ISO 32000-2 table 76).
 */
enum TilingType: int
{
    case ConstantSpacing = 1;
    case NoDistortion = 2;
    case FastConstantSpacing = 3;
}
