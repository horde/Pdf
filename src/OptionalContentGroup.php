<?php

declare(strict_types=1);

namespace Horde\Pdf;

final readonly class OptionalContentGroup
{
    public function __construct(
        public string $name,
        public bool $visibleByDefault = true,
    ) {
        if (trim($name) === '') {
            throw new PdfException('Optional content group name cannot be empty');
        }
    }
}
