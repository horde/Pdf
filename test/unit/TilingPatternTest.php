<?php

declare(strict_types=1);

namespace Horde\Pdf\Test;

use Horde\Pdf\ContentStreamBuilder;
use Horde\Pdf\Color;
use Horde\Pdf\CoreFont;
use Horde\Pdf\DeviceRgb;
use Horde\Pdf\DocumentCatalog;
use Horde\Pdf\Page;
use Horde\Pdf\PatternColorSpace;
use Horde\Pdf\PatternPaintType;
use Horde\Pdf\PdfSerializer;
use Horde\Pdf\PdfWriter;
use Horde\Pdf\Rectangle;
use Horde\Pdf\TilingPattern;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(TilingPattern::class)]
#[CoversClass(PatternColorSpace::class)]
#[CoversClass(PdfSerializer::class)]
#[CoversClass(ContentStreamBuilder::class)]
final class TilingPatternTest extends TestCase
{
    public function testColoredPatternSerialization(): void
    {
        $pattern = new TilingPattern(
            Rectangle::fromDimensions(10.0, 10.0),
            (new ContentStreamBuilder())
                ->rect(0.0, 0.0, 5.0, 5.0)
                ->setFillColor(Color::rgb(1.0, 0.0, 0.0))
                ->fill()
                ->build(),
            10.0,
            10.0,
        );
        $content = (new ContentStreamBuilder())->setFillPattern($pattern)->build();
        $catalog = new DocumentCatalog();
        $page = new Page(Rectangle::fromDimensions(100.0, 100.0));
        $page->addContentStream($content);
        $catalog->addPage($page);

        $pdf = (new PdfSerializer(compress: false))->serialize($catalog);

        $this->assertStringContainsString('/PatternType 1', $pdf);
        $this->assertStringContainsString('/PaintType 1', $pdf);
        $this->assertStringContainsString('/TilingType 1', $pdf);
        $this->assertStringContainsString('/BBox [0.00 0.00 10.00 10.00]', $pdf);
        $this->assertStringContainsString('/XStep 10.0000', $pdf);
        $this->assertStringContainsString('/YStep 10.0000', $pdf);
        $this->assertStringContainsString('/Pattern << /P1 ', $pdf);
        $this->assertStringContainsString('/Pattern', $pdf);
        $this->assertStringContainsString("/Pattern\n", $pdf);
    }

    public function testUncoloredPatternUsesBaseColorComponents(): void
    {
        $pattern = new TilingPattern(
            Rectangle::fromDimensions(4.0, 4.0),
            (new ContentStreamBuilder())
                ->rect(0.0, 0.0, 2.0, 2.0)
                ->fill()
                ->build(),
            4.0,
            4.0,
            PatternPaintType::Uncolored,
            baseColorSpace: new DeviceRgb(),
        );
        $content = (new ContentStreamBuilder())
            ->setFillPattern($pattern, [1.0, 0.0, 0.0])
            ->setStrokePattern($pattern, [0.0, 1.0, 0.0])
            ->build();

        $this->assertStringContainsString('1.0000 0.0000 0.0000 /P1 scn', $content->operators);
        $this->assertStringContainsString('0.0000 1.0000 0.0000 /P1 SCN', $content->operators);
        $this->assertSame(3, $pattern->colorSpace->componentCount());
        $this->assertSame('Pattern', $pattern->colorSpace->pdfName());

        $catalog = new DocumentCatalog();
        $page = new Page(Rectangle::fromDimensions(100.0, 100.0));
        $page->addContentStream($content);
        $catalog->addPage($page);
        $pdf = (new PdfSerializer(compress: false))->serialize($catalog);

        $this->assertStringContainsString('/PaintType 2', $pdf);
        $this->assertStringContainsString('[/Pattern /DeviceRGB]', $pdf);
    }

    public function testPatternContentResourcesAreSerialized(): void
    {
        $cellContent = (new ContentStreamBuilder())
            ->beginText()
            ->setFont(CoreFont::Helvetica->toFont(), 4.0)
            ->showText('x')
            ->endText()
            ->build();
        $pattern = new TilingPattern(
            Rectangle::fromDimensions(8.0, 8.0),
            $cellContent,
            8.0,
            8.0,
        );
        $catalog = new DocumentCatalog();
        $page = new Page(Rectangle::fromDimensions(100.0, 100.0));
        $page->addContentStream((new ContentStreamBuilder())->setFillPattern($pattern)->build());
        $catalog->addPage($page);

        $pdf = (new PdfSerializer(compress: false))->serialize($catalog);

        $this->assertStringContainsString('/Resources ', $pdf);
        $this->assertStringContainsString('/Font << /F1 ', $pdf);
        $this->assertStringContainsString('(x) Tj', $pdf);
    }

    public function testUncoloredPatternRequiresBaseColorSpace(): void
    {
        $this->expectException(\Horde\Pdf\PdfException::class);
        new TilingPattern(
            Rectangle::fromDimensions(1.0, 1.0),
            (new ContentStreamBuilder())->build(),
            1.0,
            1.0,
            PatternPaintType::Uncolored,
        );
    }

    public function testWriterPatternApi(): void
    {
        $pattern = new TilingPattern(
            Rectangle::fromDimensions(2.0, 2.0),
            (new ContentStreamBuilder())->rect(0.0, 0.0, 1.0, 1.0)->fill()->build(),
            2.0,
            2.0,
        );
        $writer = new PdfWriter(compress: false);
        $writer->addPage();
        $this->assertSame('P1', $writer->defineTilingPattern($pattern));
        $writer->setFillPattern($pattern);

        $pdf = $writer->getOutput();

        $this->assertStringContainsString('/PatternType 1', $pdf);
        $this->assertStringContainsString('/Pattern << /P1 ', $pdf);
    }
}
