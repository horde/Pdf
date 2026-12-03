<?php

declare(strict_types=1);

namespace Horde\Pdf;

final readonly class HighlightAnnotation implements Annotation
{
    /**
     * @param array<float> $quadPoints Coordinates in PDF order: top-left, top-right,
     *                                  bottom-left, bottom-right for each quadrilateral.
     */
    public function __construct(
        private Rectangle $rectangle,
        public array $quadPoints,
        public string $contents = '',
        public ?Color $color = null,
    ) {
        if (count($quadPoints) < 8 || count($quadPoints) % 8 !== 0) {
            throw new PdfException('Highlight annotations require groups of eight QuadPoints coordinates');
        }
    }

    public function subtype(): string
    {
        return 'Highlight';
    }

    public function rect(): Rectangle
    {
        return $this->rectangle;
    }
}
