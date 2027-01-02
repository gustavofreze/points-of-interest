<?php

declare(strict_types=1);

namespace PointsOfInterest\Application\Domain\Models\Commons;

use TinyBlocks\Uuid\UuidV7;

final readonly class UniqueIdentifier
{
    private function __construct(private string $value)
    {
    }

    public static function generate(): UniqueIdentifier
    {
        return new UniqueIdentifier(value: UuidV7::generate()->toString());
    }

    public function toString(): string
    {
        return $this->value;
    }
}
