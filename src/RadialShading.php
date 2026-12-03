<?php

declare(strict_types=1);

namespace Horde\Pdf;

final class RadialShading extends AbstractShading
{
    public function __construct(
        ColorSpace $colorSpace,
        public readonly float $x0,
        public readonly float $y0,
        public readonly float $r0,
        public readonly float $x1,
        public readonly float $y1,
        public readonly float $r1,
        PdfFunction $function,
        bool $extendStart = false,
        bool $extendEnd = false,
    ) {
        if ($r0 < 0 || $r1 < 0) {
            throw new PdfException('Radial shading radii cannot be negative');
        }

        parent::__construct($colorSpace, $function, new ShadingExtend($extendStart, $extendEnd));
    }

    public function shadingType(): ShadingType
    {
        return ShadingType::Radial;
    }

    public function coordinates(): array
    {
        return [$this->x0, $this->y0, $this->r0, $this->x1, $this->y1, $this->r1];
    }
}
