<?php

declare(strict_types=1);

namespace Horde\Pdf;

final readonly class OptionalContentMembership
{
    /**
     * @param array<OptionalContentGroup> $groups
     */
    public function __construct(
        public array $groups,
        public OptionalContentPolicy $policy = OptionalContentPolicy::AnyOn,
    ) {
        if ($groups === []) {
            throw new PdfException('Optional content membership requires at least one group');
        }

        foreach ($groups as $group) {
            if (!$group instanceof OptionalContentGroup) {
                throw new PdfException('Optional content membership groups must be OCGs');
            }
        }
    }
}
