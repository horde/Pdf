<?php

declare(strict_types=1);

namespace Horde\Pdf;

abstract class AbstractShading implements Shading
{
    public function __construct(
        private readonly ColorSpace $space,
        private readonly PdfFunction $mapping,
        private readonly ShadingExtend $extension,
    ) {
        if (count($mapping->range()) !== 2 * $space->componentCount()) {
            throw new PdfException('Shading function range must match its color space');
        }
    }

    public function colorSpace(): ColorSpace
    {
        return $this->space;
    }

    public function colorFunction(): PdfFunction
    {
        return $this->mapping;
    }

    public function extend(): ShadingExtend
    {
        return $this->extension;
    }
}
