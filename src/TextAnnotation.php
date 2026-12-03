<?php

declare(strict_types=1);

namespace Horde\Pdf;

final readonly class TextAnnotation implements Annotation
{
    public function __construct(
        private Rectangle $rectangle,
        public string $contents,
        public TextAnnotationIcon $icon = TextAnnotationIcon::Note,
        public bool $open = false,
        public ?Color $color = null,
    ) {}

    public function subtype(): string
    {
        return 'Text';
    }

    public function rect(): Rectangle
    {
        return $this->rectangle;
    }
}
