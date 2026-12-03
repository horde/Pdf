<?php

declare(strict_types=1);

use Horde\Pdf\Color;
use Horde\Pdf\PdfException;
use Horde\Pdf\PdfWriter;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(PdfWriter::class)]
class AdditionalAnnotationsTest extends TestCase
{
    public function testWriterSerializesAdditionalAnnotationTypes(): void
    {
        $writer = PdfWriter::fromLegacy(['format' => 'A4', 'unit' => 'pt']);
        $writer->setCompression(false);
        $writer->addPage();
        $writer->addTextAnnotation(10, 20, 30, 40, 'Note', color: Color::rgb(1, 0, 0));
        $writer->addHighlightAnnotation(50, 60, 70, 10, 'Highlighted');
        $writer->addFreeTextAnnotation(10, 100, 100, 30, 'Free text', alignment: Horde\Pdf\FreeTextAlignment::Center);
        $writer->addStampAnnotation(10, 140, 50, 20, 'Draft Stamp', 'Stamp content');
        $writer->addWidgetAnnotation(10, 170, 100, 25, 'customer.name', 'Ada', readOnly: true);

        $pdf = $writer->getOutput();

        $this->assertMatchesRegularExpression('/\/Annots \[(?:\d+ 0 R ){5}\]/', $pdf);
        $this->assertStringContainsString('/Subtype /Text', $pdf);
        $this->assertStringContainsString('/Name /Note /Contents (Note) /Open false /C [1.000 0.000 0.000]', $pdf);
        $this->assertStringContainsString('/Subtype /Highlight', $pdf);
        $this->assertStringContainsString('/QuadPoints [50.00 781.89 120.00 781.89 50.00 771.89 120.00 771.89]', $pdf);
        $this->assertStringContainsString('/Subtype /FreeText', $pdf);
        $this->assertStringContainsString('/DA (/Helv 12 Tf 0 g) /Q 1', $pdf);
        $this->assertStringContainsString('/Subtype /Stamp /Rect [10.00 681.89 60.00 701.89] /Border [0 0 0] /Name /Draft#20Stamp', $pdf);
        $this->assertStringContainsString('/Subtype /Widget', $pdf);
        $this->assertStringContainsString('/FT /Tx /T (customer.name) /V (Ada)', $pdf);
        $this->assertStringContainsString('/Ff 1', $pdf);
    }

    public function testHighlightRequiresCompleteQuadPoints(): void
    {
        $this->expectException(PdfException::class);
        new Horde\Pdf\HighlightAnnotation(
            new Horde\Pdf\Rectangle(0, 0, 10, 10),
            [0, 0, 10, 0],
        );
    }
}
