<?php

declare(strict_types=1);

namespace Horde\Pdf\Test;

use Horde\Pdf\ContentStreamBuilder;
use Horde\Pdf\DocumentCatalog;
use Horde\Pdf\OptionalContentGroup;
use Horde\Pdf\OptionalContentMembership;
use Horde\Pdf\OptionalContentPolicy;
use Horde\Pdf\Page;
use Horde\Pdf\PdfException;
use Horde\Pdf\PdfSerializer;
use Horde\Pdf\PdfVersion;
use Horde\Pdf\PdfWriter;
use Horde\Pdf\Rectangle;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(OptionalContentGroup::class)]
#[CoversClass(OptionalContentMembership::class)]
#[CoversClass(OptionalContentPolicy::class)]
#[CoversClass(PdfSerializer::class)]
#[CoversClass(ContentStreamBuilder::class)]
#[CoversClass(PdfWriter::class)]
final class OptionalContentTest extends TestCase
{
    public function testGroupVisibilityAndMarkedContentSerialization(): void
    {
        $group = new OptionalContentGroup('Draft', false);
        $content = (new ContentStreamBuilder())
            ->beginOptionalContent($group)
            ->rect(0.0, 0.0, 10.0, 10.0)
            ->fill()
            ->endOptionalContent()
            ->build();
        $catalog = new DocumentCatalog(PdfVersion::V1_4);
        $page = new Page(Rectangle::fromDimensions(100.0, 100.0));
        $page->addContentStream($content);
        $catalog->addPage($page);

        $pdf = (new PdfSerializer(compress: false))->serialize($catalog);

        $this->assertSame(
            "/OC /OC1 BDC\n0.00 0.00 10.00 10.00 re\nf\nEMC",
            $content->operators,
        );
        $this->assertStringContainsString('/Type /OCG /Name (Draft)', $pdf);
        $this->assertStringContainsString('/Properties << /OC1 ', $pdf);
        $this->assertStringContainsString('/OCProperties <</OCGs [', $pdf);
        $this->assertStringContainsString('/OFF [', $pdf);
        $this->assertStringContainsString('/Order [', $pdf);
        $this->assertStringStartsWith('%PDF-1.5', $pdf);
    }

    public function testMembershipDictionaryReferencesItsGroups(): void
    {
        $groupA = new OptionalContentGroup('A');
        $groupB = new OptionalContentGroup('B');
        $membership = new OptionalContentMembership(
            [$groupA, $groupB],
            OptionalContentPolicy::AllOn,
        );
        $content = (new ContentStreamBuilder())
            ->beginOptionalContent($membership)
            ->endOptionalContent()
            ->build();
        $catalog = new DocumentCatalog();
        $page = new Page(Rectangle::fromDimensions(100.0, 100.0));
        $page->addContentStream($content);
        $catalog->addPage($page);

        $pdf = (new PdfSerializer(compress: false))->serialize($catalog);

        $this->assertStringContainsString('/Type /OCMD /OCGs [', $pdf);
        $this->assertStringContainsString('/P /AllOn', $pdf);
        $this->assertStringContainsString('/Name (A)', $pdf);
        $this->assertStringContainsString('/Name (B)', $pdf);
    }

    public function testWriterLayerApi(): void
    {
        $writer = new PdfWriter(compress: false);
        $writer->defineLayer('Annotations');
        $writer->addPage();
        $writer->beginLayer('Annotations');
        $writer->line(0.0, 0.0, 10.0, 10.0);
        $writer->endLayer();

        $pdf = $writer->getOutput();

        $this->assertStringContainsString('/Type /OCG /Name (Annotations)', $pdf);
        $this->assertStringContainsString('/Properties << /OC1 ', $pdf);
        $this->assertStringContainsString('/OC /OC1 BDC', $pdf);
    }

    public function testWriterRejectsUnclosedLayerAtPageEnd(): void
    {
        $writer = new PdfWriter();
        $writer->addPage();
        $writer->beginLayer($writer->defineLayer('Unclosed'));

        $this->expectException(PdfException::class);
        $writer->close();
    }
}
