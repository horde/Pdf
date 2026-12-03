<?php

declare(strict_types=1);

namespace Horde\Pdf;

enum OptionalContentPolicy: string
{
    case AllOn = 'AllOn';
    case AnyOn = 'AnyOn';
    case AnyOff = 'AnyOff';
    case AllOff = 'AllOff';
}
