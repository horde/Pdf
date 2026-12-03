<?php

declare(strict_types=1);

namespace Horde\Pdf;

final readonly class StampAnnotation implements Annotation
{
    public function __construct(
        private Rectangle $rectangle,
        public string $name = 'Draft',
        public string $contents = '',
    ) {}

    public function subtype(): string
    {
        return 'Stamp';
    }

    public function rect(): Rectangle
    {
        return $this->rectangle;
    }
}
