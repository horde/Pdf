<?php

declare(strict_types=1);

namespace Horde\Pdf;

final readonly class WidgetAnnotation implements Annotation
{
    public function __construct(
        private Rectangle $rectangle,
        public string $fieldName,
        public string $value = '',
        public string $defaultAppearance = '/Helv 12 Tf 0 g',
        public bool $readOnly = false,
    ) {
        if ($fieldName === '') {
            throw new PdfException('Widget annotations require a field name');
        }
    }

    public function subtype(): string
    {
        return 'Widget';
    }

    public function rect(): Rectangle
    {
        return $this->rectangle;
    }
}
