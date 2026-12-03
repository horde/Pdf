<?php

declare(strict_types=1);

use Horde\Pdf\DeviceNColor;
use Horde\Pdf\DeviceNColorSpace;
use Horde\Pdf\ExponentialFunction;
use Horde\Pdf\IccBasedColorSpace;
use Horde\Pdf\IccColor;
use Horde\Pdf\IccProfile;
use Horde\Pdf\PdfWriter;
use Horde\Pdf\SeparationColor;
use Horde\Pdf\SeparationColorSpace;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(PdfWriter::class)]
#[CoversClass(IccBasedColorSpace::class)]
#[CoversClass(SeparationColorSpace::class)]
#[CoversClass(DeviceNColorSpace::class)]
class ExtendedColorWriterTest extends TestCase
{
    public function testWriterSupportsIccFillAndStrokeColors(): void
    {
        $writer = $this->makeWriter();
        $writer->addPage();
        $colorSpace = new IccBasedColorSpace(new IccProfile('PROFILE', 3));
        $color = new IccColor($colorSpace, 0.1, 0.2, 0.3);

        $writer->setFillColorIcc($color);
        $writer->setStrokeColorIcc($color);
        $pdf = $writer->getOutput();

        $this->assertStringContainsString('/CS1 cs 0.100 0.200 0.300 sc', $pdf);
        $this->assertStringContainsString('/CS1 CS 0.100 0.200 0.300 SC', $pdf);
        $this->assertStringContainsString('[/ICCBased ', $pdf);
        $this->assertStringContainsString('/ColorSpace << /CS1 ', $pdf);
    }

    public function testWriterSupportsSpotColorsWithIccAlternateAndAttributes(): void
    {
        $writer = $this->makeWriter();
        $writer->addPage();

        $alternateSpace = new IccBasedColorSpace(new IccProfile('ALTERNATE', 3));
        $spotSpace = new SeparationColorSpace(
            'Spot Blue',
            $alternateSpace,
            new ExponentialFunction([0.0, 0.0, 0.0], [0.0, 0.2, 1.0]),
        );
        $deviceNSpace = new DeviceNColorSpace(
            ['Spot Blue', 'Spot Orange'],
            $alternateSpace,
            new ExponentialFunction([0.0, 0.0, 0.0], [0.0, 0.4, 1.0]),
            [
                'Subtype' => 'DeviceN',
                'Colorants' => ['Spot Blue' => $spotSpace],
                'Process' => [
                    'ColorSpace' => $alternateSpace,
                    'Components' => ['Cyan', 'Magenta', 'Yellow'],
                ],
                'MixingHints' => [
                    'Solidities' => ['Spot Blue' => 0.9],
                    'PrintingOrder' => ['Spot Blue', 'Spot Orange'],
                    'DotGain' => [
                        'Spot Blue' => new ExponentialFunction([0.0], [1.0], 1.0),
                    ],
                ],
            ],
        );

        $writer->setSeparationFillColor(new SeparationColor($spotSpace, 0.75));
        $writer->setSeparationStrokeColor(new SeparationColor($spotSpace, 0.25));
        $writer->setDeviceNFillColor(new DeviceNColor($deviceNSpace, 0.5, 0.8));
        $writer->setDeviceNStrokeColor(new DeviceNColor($deviceNSpace, 0.2, 0.6));
        $pdf = $writer->getOutput();

        $this->assertStringContainsString('/CS1 cs 0.750 sc', $pdf);
        $this->assertStringContainsString('/CS1 CS 0.250 SC', $pdf);
        $this->assertStringContainsString('/CS2 cs 0.500 0.800 sc', $pdf);
        $this->assertStringContainsString('/CS2 CS 0.200 0.600 SC', $pdf);
        $this->assertMatchesRegularExpression('~\[/Separation /Spot#20Blue \d+ 0 R \d+ 0 R\]~', $pdf);
        $this->assertMatchesRegularExpression('~\[/DeviceN \[/Spot#20Blue /Spot#20Orange\] \d+ 0 R \d+ 0 R <<~', $pdf);
        $this->assertStringContainsString('/Colorants <</Spot#20Blue ', $pdf);
        $this->assertStringContainsString('/Process <</ColorSpace ', $pdf);
        $this->assertStringContainsString('/MixingHints <</Solidities <</Spot#20Blue 0.9>> /PrintingOrder [/Spot#20Blue /Spot#20Orange] /DotGain <<', $pdf);
        $this->assertMatchesRegularExpression('~/DotGain <</Spot#20Blue \d+ 0 R>>~', $pdf);
    }

    private function makeWriter(): PdfWriter
    {
        $writer = PdfWriter::fromLegacy(['format' => 'A4', 'unit' => 'pt']);
        $writer->setCompression(false);

        return $writer;
    }
}
