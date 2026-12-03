<?php

declare(strict_types=1);

namespace Horde\Pdf;

/**
 * Whether a gradient continues beyond its start and end points.
 */
final readonly class ShadingExtend
{
    public function __construct(
        public bool $start = false,
        public bool $end = false,
    ) {}
}
