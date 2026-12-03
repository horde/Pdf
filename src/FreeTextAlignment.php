<?php

declare(strict_types=1);

namespace Horde\Pdf;

/**
 * Free text annotation quadding (/Q) values.
 */
enum FreeTextAlignment: int
{
    case Left = 0;
    case Center = 1;
    case Right = 2;
}
