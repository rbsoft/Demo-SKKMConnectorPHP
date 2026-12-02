<?php

declare(strict_types=1);

namespace Skkm\Demo;

use Closure;
use RBSoftSkkm\SkkmConnector;

/** Один пример коллекции. */
final class ExampleItem
{
    /**
     * @param list<string> $groupPath
     * @param array<string,true> $fields Поля Sample, которые читает исходник примера
     */
    public function __construct(
        public readonly string $id,
        public readonly array $groupPath,
        public readonly string $title,
        public readonly int $sortOrder,
        public readonly string $call,
        public readonly array $fields,
        public readonly bool $documentIdOptional,
        public readonly bool $guidOptional,
        public readonly string $source,
        public readonly Closure $run,
    ) {
    }

    public function uses(string $field): bool
    {
        return isset($this->fields[$field]);
    }

    public function invoke(Sample $sample): SkkmConnector
    {
        // Пример объявляет только нужные ему поля — значения берём из Sample по имени параметра.
        $args = [];
        foreach ((new \ReflectionFunction($this->run))->getParameters() as $parameter) {
            $name = $parameter->getName();
            $args[] = $name === 'kkm' ? $sample->connector : $sample->{$name};
        }
        $result = ($this->run)(...$args);

        return $result instanceof SkkmConnector ? $result : $sample->connector;
    }

    /** @return array<string,mixed> */
    public function payload(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'call' => $this->call,
            'fields' => array_keys($this->fields),
            'documentIdOptional' => $this->documentIdOptional,
            'guidOptional' => $this->guidOptional,
        ];
    }
}
