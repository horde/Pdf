<?php

declare(strict_types=1);

namespace Horde\Pdf;

final class ResourceDictionary
{
    /** @var array<string, Font> */
    private array $fonts = [];

    /** @var array<string, ImageXObject> */
    private array $images = [];

    /** @var array<string, ExtGState> */
    private array $extGraphicsStates = [];

    /** @var array<string, FormXObject> */
    private array $forms = [];

    /** @var array<string, ColorSpace> */
    private array $colorSpaces = [];

    /** @var array<string, Shading> */
    private array $shadings = [];

    /** @var array<string, TilingPattern> */
    private array $patterns = [];

    /** @var array<string, OptionalContentGroup|OptionalContentMembership> */
    private array $optionalContent = [];

    public function addFont(string $name, Font $font): void
    {
        $this->fonts[$name] = $font;
    }

    public function addImage(string $name, ImageXObject $image): void
    {
        $this->images[$name] = $image;
    }

    public function addExtGState(string $name, ExtGState $gs): void
    {
        $this->extGraphicsStates[$name] = $gs;
    }

    public function addForm(string $name, FormXObject $form): void
    {
        $this->forms[$name] = $form;
    }

    public function addColorSpace(string $name, ColorSpace $cs): void
    {
        $this->colorSpaces[$name] = $cs;
    }

    public function addShading(string $name, Shading $shading): void
    {
        $this->shadings[$name] = $shading;
    }

    public function addPattern(string $name, TilingPattern $pattern): void
    {
        $this->patterns[$name] = $pattern;
    }

    public function addOptionalContent(
        string $name,
        OptionalContentGroup|OptionalContentMembership $content,
    ): void {
        $this->optionalContent[$name] = $content;
    }

    /**
     * @return array<string, Font>
     */
    public function fonts(): array
    {
        return $this->fonts;
    }

    /**
     * @return array<string, ImageXObject>
     */
    public function images(): array
    {
        return $this->images;
    }

    /**
     * @return array<string, ExtGState>
     */
    public function extGraphicsStates(): array
    {
        return $this->extGraphicsStates;
    }

    /**
     * @return array<string, FormXObject>
     */
    public function forms(): array
    {
        return $this->forms;
    }

    /**
     * @return array<string, ColorSpace>
     */
    public function colorSpaces(): array
    {
        return $this->colorSpaces;
    }

    /**
     * @return array<string, Shading>
     */
    public function shadings(): array
    {
        return $this->shadings;
    }

    /**
     * @return array<string, TilingPattern>
     */
    public function patterns(): array
    {
        return $this->patterns;
    }

    /**
     * @return array<string, OptionalContentGroup|OptionalContentMembership>
     */
    public function optionalContent(): array
    {
        return $this->optionalContent;
    }

    public function merge(self $other): void
    {
        foreach ($other->fonts as $name => $font) {
            if (!isset($this->fonts[$name])) {
                $this->fonts[$name] = $font;
            }
        }

        foreach ($other->images as $name => $image) {
            if (!isset($this->images[$name])) {
                $this->images[$name] = $image;
            }
        }

        foreach ($other->extGraphicsStates as $name => $gs) {
            if (!isset($this->extGraphicsStates[$name])) {
                $this->extGraphicsStates[$name] = $gs;
            }
        }

        foreach ($other->forms as $name => $form) {
            if (!isset($this->forms[$name])) {
                $this->forms[$name] = $form;
            }
        }

        foreach ($other->colorSpaces as $name => $cs) {
            if (!isset($this->colorSpaces[$name])) {
                $this->colorSpaces[$name] = $cs;
            }
        }

        foreach ($other->shadings as $name => $shading) {
            if (!isset($this->shadings[$name])) {
                $this->shadings[$name] = $shading;
            }
        }

        foreach ($other->patterns as $name => $pattern) {
            if (!isset($this->patterns[$name])) {
                $this->patterns[$name] = $pattern;
            }
        }

        foreach ($other->optionalContent as $name => $content) {
            if (!isset($this->optionalContent[$name])) {
                $this->optionalContent[$name] = $content;
            }
        }
    }

    public function isEmpty(): bool
    {
        return empty($this->fonts)
            && empty($this->images)
            && empty($this->extGraphicsStates)
            && empty($this->forms)
            && empty($this->colorSpaces)
            && empty($this->shadings)
            && empty($this->patterns)
            && empty($this->optionalContent);
    }
}
