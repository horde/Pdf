<?php

declare(strict_types=1);

namespace Horde\Pdf;

final class DeviceNColorSpace implements ColorSpace
{
    /**
     * @param array<string> $colorantNames
     * @param array<string, mixed>|null $attributes Strings represent PDF names.
     *        Arrays represent PDF arrays or dictionaries. ColorSpace and PdfFunction
     *        values are emitted as indirect references.
     */
    public function __construct(
        public readonly array $colorantNames,
        public readonly ColorSpace $alternateSpace,
        public readonly PdfFunction $tintTransform,
        public readonly ?array $attributes = null,
    ) {
        if ($colorantNames === []) {
            throw new PdfException('DeviceN color spaces require at least one colorant');
        }

        foreach ($colorantNames as $colorantName) {
            if (!is_string($colorantName) || $colorantName === '') {
                throw new PdfException('DeviceN colorant names must be non-empty strings');
            }
        }

        if (count(array_unique($colorantNames)) !== count($colorantNames)) {
            throw new PdfException('DeviceN colorant names must be unique');
        }
    }

    public function pdfName(): string
    {
        return 'DeviceN';
    }

    public function componentCount(): int
    {
        return count($this->colorantNames);
    }
}
