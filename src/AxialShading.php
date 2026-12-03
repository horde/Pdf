<?php

declare(strict_types=1);

namespace Horde\Pdf;

final class AxialShading extends AbstractShading
{
    public function __construct(
        ColorSpace $colorSpace,
        public readonly float $x0,
        public readonly float $y0,
        public readonly float $x1,
        public readonly float $y1,
        PdfFunction $function,
        bool $extendStart = false,
        bool $extendEnd = false,
    ) {
        parent::__construct($colorSpace, $function, new ShadingExtend($extendStart, $extendEnd));
    }

    public function shadingType(): ShadingType
    {
        return ShadingType::Axial;
    }

    public function coordinates(): array
    {
        return [$this->x0, $this->y0, $this->x1, $this->y1];
    }
}
