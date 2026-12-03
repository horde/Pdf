<?php

declare(strict_types=1);

namespace Horde\Pdf;

final readonly class TilingPattern
{
    public PatternColorSpace $colorSpace;

    public function __construct(
        public Rectangle $bbox,
        public ContentStream $content,
        public float $xStep,
        public float $yStep,
        public PatternPaintType $paintType = PatternPaintType::Colored,
        public TilingType $tilingType = TilingType::ConstantSpacing,
        ?ColorSpace $baseColorSpace = null,
    ) {
        if (!is_finite($xStep) || !is_finite($yStep) || $xStep == 0.0 || $yStep == 0.0) {
            throw new PdfException('Tiling pattern steps must be finite and non-zero');
        }

        if ($paintType === PatternPaintType::Colored && $baseColorSpace !== null) {
            throw new PdfException('Colored tiling patterns cannot have a base color space');
        }

        if ($paintType === PatternPaintType::Uncolored && $baseColorSpace === null) {
            throw new PdfException('Uncolored tiling patterns require a base color space');
        }

        $this->colorSpace = new PatternColorSpace($baseColorSpace);
    }
}
