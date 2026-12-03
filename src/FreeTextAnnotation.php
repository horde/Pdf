<?php

declare(strict_types=1);

namespace Horde\Pdf;

final readonly class FreeTextAnnotation implements Annotation
{
    public function __construct(
        private Rectangle $rectangle,
        public string $contents,
        public string $defaultAppearance = '/Helv 12 Tf 0 g',
        public FreeTextAlignment $alignment = FreeTextAlignment::Left,
        public ?Color $color = null,
    ) {}

    public function subtype(): string
    {
        return 'FreeText';
    }

    public function rect(): Rectangle
    {
        return $this->rectangle;
    }
}
