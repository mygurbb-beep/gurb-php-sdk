<?php

declare(strict_types=1);

namespace Gurb\Model;

use Gurb\Internal\Decode;

/** A category of the community's groups («التصنيف»), 1.12.0. */
final class GroupCategory
{
    private function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly ?string $description,
        /** The admin's own order, starting at 0. The list already comes in it. */
        public readonly int $sortOrder,
        /** Counts the groups `groups->list()` returns. 0 is normal: a category can be empty. */
        public readonly int $groupCount,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Decode::str($data, 'id'),
            name: Decode::str($data, 'name'),
            description: Decode::nullableStr($data, 'description'),
            sortOrder: Decode::int($data, 'sortOrder'),
            groupCount: Decode::int($data, 'groupCount'),
        );
    }
}
