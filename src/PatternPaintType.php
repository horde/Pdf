<?php

declare(strict_types=1);

namespace Horde\Pdf;

enum PatternPaintType: int
{
    case Colored = 1;
    case Uncolored = 2;
}
