<?php

declare(strict_types=1);

namespace Horde\Pdf;

final readonly class PatternColorSpace implements ColorSpace
{
    public function __construct(
        public ?ColorSpace $baseColorSpace = null,
    ) {
        if ($baseColorSpace instanceof self) {
            throw new PdfException('A pattern color space cannot use Pattern as its base color space');
        }
    }

    public function pdfName(): string
    {
        return 'Pattern';
    }

    public function componentCount(): int
    {
        return $this->baseColorSpace?->componentCount() ?? 0;
    }
}
