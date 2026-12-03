<?php

declare(strict_types=1);

namespace Horde\Pdf;

final readonly class StitchingFunction implements PdfFunction
{
    /**
     * @param array<ExponentialFunction> $functions
     * @param array<float> $bounds
     * @param array<float> $encode
     * @param array<float> $domain
     */
    public function __construct(
        public array $functions,
        public array $bounds,
        public array $encode,
        public array $domain = [0.0, 1.0],
    ) {
        if (count($functions) < 2) {
            throw new PdfException('A stitching function requires at least two functions');
        }

        if (count($bounds) !== count($functions) - 1) {
            throw new PdfException('A stitching function requires one fewer bound than functions');
        }

        if (count($encode) !== 2 * count($functions)) {
            throw new PdfException('A stitching function requires two encode values per function');
        }

        if (count($domain) !== 2 || $domain[0] >= $domain[1]) {
            throw new PdfException('A stitching function requires an increasing two-value domain');
        }

        $previousBound = $domain[0];
        foreach ($bounds as $bound) {
            if ($bound <= $previousBound || $bound >= $domain[1]) {
                throw new PdfException('Stitching function bounds must increase within the domain');
            }
            $previousBound = $bound;
        }

        $rangeLength = count($functions[0]->range());
        foreach ($functions as $function) {
            if (count($function->range()) !== $rangeLength) {
                throw new PdfException('All stitching functions must have the same number of outputs');
            }
        }
    }

    public function functionType(): int
    {
        return 3;
    }

    public function domain(): array
    {
        return $this->domain;
    }

    public function range(): array
    {
        $ranges = array_map(fn(ExponentialFunction $function) => $function->range(), $this->functions);
        $result = [];
        for ($i = 0; $i < count($ranges[0]); $i += 2) {
            $minimum = $ranges[0][$i];
            $maximum = $ranges[0][$i + 1];
            foreach (array_slice($ranges, 1) as $range) {
                $minimum = min($minimum, $range[$i]);
                $maximum = max($maximum, $range[$i + 1]);
            }
            $result[] = $minimum;
            $result[] = $maximum;
        }

        return $result;
    }
}
