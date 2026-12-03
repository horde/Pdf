<?php

declare(strict_types=1);

namespace Horde\Pdf;

/**
 * Predefined icon names for text annotations (ISO 32000-2 table 175).
 */
enum TextAnnotationIcon: string
{
    case Comment = 'Comment';
    case Key = 'Key';
    case Note = 'Note';
    case Help = 'Help';
    case NewParagraph = 'NewParagraph';
    case Paragraph = 'Paragraph';
    case Insert = 'Insert';
}
