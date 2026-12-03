<?php

declare(strict_types=1);

namespace Horde\Pdf;

/**
 * Supported shading dictionary types (ISO 32000-2 table 78).
 */
enum ShadingType: int
{
    case Axial = 2;
    case Radial = 3;
}
