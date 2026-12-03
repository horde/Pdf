<?php

declare(strict_types=1);

namespace Horde\Pdf\Test;

use Horde\Pdf\AxialShading;
use Horde\Pdf\Color;
use Horde\Pdf\ContentStreamBuilder;
use Horde\Pdf\DeviceRgb;
use Horde\Pdf\DocumentCatalog;
use Horde\Pdf\ExponentialFunction;
use Horde\Pdf\FormXObject;
use Horde\Pdf\IccBasedColorSpace;
use Horde\Pdf\IccProfile;
use Horde\Pdf\Page;
use Horde\Pdf\PdfSerializer;
use Horde\Pdf\PdfWriter;
use Horde\Pdf\RadialShading;
use Horde\Pdf\Rectangle;
use Horde\Pdf\StitchingFunction;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(AxialShading::class)]
#[CoversClass(RadialShading::class)]
#[CoversClass(StitchingFunction::class)]
#[CoversClass(PdfSerializer::class)]
#[CoversClass(ContentStreamBuilder::class)]
#[CoversClass(PdfWriter::class)]
final class ShadingTest extends TestCase
{
    public function testBuilderRegistersAndReusesShadingResource(): void
    {
        $shading = new AxialShading(
            new DeviceRgb(),
            0.0,
            0.0,
            100.0,
            0.0,
            new ExponentialFunction([1.0, 0.0, 0.0], [0.0, 0.0, 1.0]),
        );
        $content = (new ContentStreamBuilder())
            ->shade($shading)
            ->shade($shading)
            ->build();

        $this->assertSame("/Sh1 sh\n/Sh1 sh", $content->operators);
        $this->assertSame(['Sh1' => $shading], $content->resources->shadings());
    }

    public function testAxialAndRadialShadingSerialization(): void
    {
        $catalog = new DocumentCatalog();
        $content = (new ContentStreamBuilder())
            ->shade(new AxialShading(
                new DeviceRgb(),
                10.0,
                20.0,
                300.0,
                20.0,
                new ExponentialFunction([1.0, 0.0, 0.0], [0.0, 0.0, 1.0]),
                true,
                false,
            ))
            ->shade(new RadialShading(
                new DeviceRgb(),
                100.0,
                100.0,
                10.0,
                120.0,
                120.0,
                80.0,
                new ExponentialFunction([1.0, 1.0, 1.0], [0.0, 0.0, 0.0]),
            ))
            ->build();
        $page = new Page(Rectangle::fromDimensions(595.28, 841.89));
        $page->addContentStream($content);
        $catalog->addPage($page);

        $pdf = (new PdfSerializer(compress: false))->serialize($catalog);

        $this->assertStringContainsString('/Shading << /Sh1 ', $pdf);
        $this->assertStringContainsString('/Sh2 ', $pdf);
        $this->assertStringContainsString('/ShadingType 2', $pdf);
        $this->assertStringContainsString('/ShadingType 3', $pdf);
        $this->assertStringContainsString('/Coords [10.0000 20.0000 300.0000 20.0000]', $pdf);
        $this->assertStringContainsString('/Coords [100.0000 100.0000 10.0000 120.0000 120.0000 80.0000]', $pdf);
        $this->assertStringContainsString('/Extend [true false]', $pdf);
        $this->assertStringContainsString('/ColorSpace /DeviceRGB', $pdf);
    }

    public function testCustomColorSpaceAndStitchingFunction(): void
    {
        $profileSpace = new IccBasedColorSpace(new IccProfile('PROFILE', 3));
        $multiStop = new StitchingFunction(
            [
                new ExponentialFunction([1.0, 0.0, 0.0], [0.0, 1.0, 0.0]),
                new ExponentialFunction([0.0, 1.0, 0.0], [0.0, 0.0, 1.0]),
            ],
            [0.5],
            [0.0, 1.0, 0.0, 1.0],
        );
        $catalog = new DocumentCatalog();
        $page = new Page(Rectangle::fromDimensions(595.28, 841.89));
        $page->addContentStream(
            (new ContentStreamBuilder())
                ->shade(new AxialShading($profileSpace, 0.0, 0.0, 100.0, 100.0, $multiStop))
                ->build(),
        );
        $catalog->addPage($page);

        $pdf = (new PdfSerializer(compress: false))->serialize($catalog);

        $this->assertStringContainsString('/FunctionType 3', $pdf);
        $this->assertStringContainsString('/Bounds [0.5000]', $pdf);
        $this->assertStringContainsString('/Functions [<</FunctionType 2', $pdf);
        $this->assertMatchesRegularExpression('#/ColorSpace \d+ 0 R#', $pdf);
        $this->assertStringContainsString('/ICCBased', $pdf);
    }

    public function testShadingResourcesInsideFormXObject(): void
    {
        $shading = new AxialShading(
            new DeviceRgb(),
            0.0,
            0.0,
            10.0,
            10.0,
            new ExponentialFunction([0.0, 0.0, 0.0], [1.0, 1.0, 1.0]),
        );
        $form = FormXObject::create(
            Rectangle::fromDimensions(100.0, 100.0),
            (new ContentStreamBuilder())->shade($shading)->build(),
        );
        $catalog = new DocumentCatalog();
        $page = new Page(Rectangle::fromDimensions(595.28, 841.89));
        $page->addContentStream((new ContentStreamBuilder())->drawFormXObject($form)->build());
        $catalog->addPage($page);

        $pdf = (new PdfSerializer(compress: false))->serialize($catalog);

        $this->assertStringContainsString('/Shading << /Sh1 ', $pdf);
        $this->assertStringContainsString('/Subtype /Form', $pdf);
    }

    public function testWriterLinearGradient(): void
    {
        $writer = new PdfWriter(compress: false);
        $writer->addPage();
        $writer->linearGradient(0.0, 0.0, 100.0, 0.0, Color::rgb(1.0, 0.0, 0.0), Color::rgb(0.0, 0.0, 1.0));

        $pdf = $writer->getOutput();

        $this->assertStringContainsString('/ShadingType 2', $pdf);
        $this->assertStringContainsString('/Shading << /Sh1 ', $pdf);
        $this->assertStringContainsString('/Extend [false false]', $pdf);
    }
}
