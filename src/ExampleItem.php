<?php

declare(strict_types=1);

namespace Skkm\Demo;

use Closure;

/**
 * Один пример коллекции: метаданные, исходник (тело замыкания) и само замыкание.
 */
final class ExampleItem
{
    /**
     * @param string[] $groupPath
     */
    public function __construct(
        public readonly string $id,
        public readonly array $groupPath,
        public readonly string $title,
        public readonly int $sortOrder,
        public readonly bool $needDocumentId,
        public readonly string $verb,
        public readonly string $source,
        public readonly Closure $run,
    ) {
    }

    public function httpMethod(): string
    {
        return $this->verb;
    }
}
