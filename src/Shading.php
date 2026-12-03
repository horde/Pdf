<?php

declare(strict_types=1);

namespace Horde\Pdf;

interface Shading
{
    public function shadingType(): ShadingType;

    public function colorSpace(): ColorSpace;

    /** @return list<float> */
    public function coordinates(): array;

    public function colorFunction(): PdfFunction;

    public function extend(): ShadingExtend;
}
