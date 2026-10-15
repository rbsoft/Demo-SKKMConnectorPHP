<?php

declare(strict_types=1);

namespace Skkm\Demo;

use Closure;
use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionFunction;
use Skkm\Connector\ServerKkm;
use SplFileInfo;

/**
 * Реестр примеров: загружает файлы примеров (каждый возвращает массив с
 * замыканием), строит упорядоченное дерево коллекции (порядок как в ExampleHost.cs).
 */
final class Registry
{
    private const ROOT_ORDER = ['Авторизация', 'Служебные', 'Администрирование', 'Работа с ККМ'];

    private const KNOWN_ORDER = [
        'ККТ' => 0, 'Служба' => 1,
        'Кассовые смены' => 0, 'Отчеты' => 1, 'Печать чеков' => 2, 'Примеры чеков' => 0,
        'Корректировочные чеки' => 3, 'Корректировки ФФД 1.0.5' => 0, 'Корректировки ФФД 1.2' => 1,
        'Денежный ящик' => 4, 'Нефискальные чеки' => 5, 'Рекламные чеки' => 0,
        'Работа с картинками' => 1, 'Очередь' => 6, 'Работа с маркировкой' => 7,
        'Фискализация' => 8, 'Шаблоны чека' => 9, 'Операции' => 10,
    ];

    /** @var array<string,ExampleItem> */
    private array $items = [];

    public function __construct(string $examplesDir)
    {
        if (!is_dir($examplesDir)) {
            return;
        }
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($examplesDir, FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if ($file instanceof SplFileInfo && $file->getExtension() === 'php') {
                $item = $this->load($file->getPathname());
                if ($item !== null) {
                    $this->items[$item->id] = $item;
                }
            }
        }
    }

    /** @return array<string,ExampleItem> */
    public function items(): array
    {
        return $this->items;
    }

    public function get(string $id): ?ExampleItem
    {
        return $this->items[$id] ?? null;
    }

    /**
     * @return list<array<string,mixed>>
     */
    public function tree(): array
    {
        /** @var array<string,array<string,mixed>> $roots */
        $roots = [];
        foreach ($this->items as $item) {
            $path = $item->groupPath === [] ? ['Прочее'] : $item->groupPath;
            $roots[$path[0]] ??= ['title' => $path[0], 'item' => null, 'children' => []];
            $node = &$roots[$path[0]];
            for ($i = 1, $n = count($path); $i < $n; $i++) {
                $node = &$this->child($node['children'], $path[$i]);
            }
            $node['children'][] = ['title' => $item->title, 'item' => $this->payload($item), 'children' => []];
            unset($node);
        }

        $list = array_values($roots);
        usort($list, fn ($a, $b) => $this->rootIndex($a['title']) <=> $this->rootIndex($b['title']));

        return array_map([$this, 'sortNode'], $list);
    }

    /**
     * @param array<string,mixed> $connection
     */
    public function run(ExampleItem $item, array $connection): ServerKkm
    {
        $kkm = new ServerKkm();
        $kkm->address = trim((string) ($connection['address'] ?? ''));
        $kkm->token = trim((string) ($connection['token'] ?? ''));

        $deviceName = trim((string) ($connection['device'] ?? ''));
        $cashierName = trim((string) ($connection['cashier'] ?? ''));
        $cashierVatin = trim((string) ($connection['cashierVatin'] ?? ''));
        $documentId = trim((string) ($connection['documentId'] ?? ''));
        $fromDate = trim((string) ($connection['from'] ?? ''));
        $toDate = trim((string) ($connection['to'] ?? ''));
        $filePath = trim((string) ($connection['filePath'] ?? ''));
        $kkm->shiftsFrom = $fromDate;
        $kkm->shiftsTo = $toDate;

        // Лишний 8-й аргумент ($filePath) безопасно игнорируется замыканиями с 7 параметрами.
        $result = ($item->run)($kkm, $deviceName, $cashierName, $cashierVatin, $documentId, $fromDate, $toDate, $filePath);

        return $result instanceof ServerKkm ? $result : $kkm;
    }

    private function load(string $file): ?ExampleItem
    {
        /** @var mixed $def */
        $def = require $file;
        if (!is_array($def) || !(($def['run'] ?? null) instanceof Closure)) {
            return null;
        }
        /** @var Closure $run */
        $run = $def['run'];
        $ref = new ReflectionFunction($run);
        $source = ExampleSource::read($file, (int) $ref->getStartLine());

        $group = (string) ($def['group'] ?? 'Прочее');
        $parts = array_values(array_filter(array_map('trim', explode('|', $group)), static fn ($s) => $s !== ''));

        return new ExampleItem(
            id: pathinfo($file, PATHINFO_FILENAME),
            groupPath: $parts,
            title: (string) ($def['title'] ?? pathinfo($file, PATHINFO_FILENAME)),
            sortOrder: (int) ($def['sort'] ?? PHP_INT_MAX),
            needDocumentId: (bool) ($def['needDocumentId'] ?? false),
            verb: self::deriveVerb($source),
            source: $source,
            run: $run,
        );
    }

    /** HTTP-глагол по последнему вызову метода коннектора в исходнике. */
    private static function deriveVerb(string $source): string
    {
        if (!preg_match_all('/\$kkm\s*->\s*([A-Za-z_]\w*)\s*\(/', $source, $m) || $m[1] === []) {
            return 'POST';
        }
        $name = (string) end($m[1]);
        // GET-методы коннектора без префикса get.
        if (in_array($name, ['ping', 'connect'], true)) {
            return 'GET';
        }
        if (str_starts_with($name, 'get')) {
            return 'GET';
        }
        if (str_starts_with($name, 'delete')) {
            return 'DELETE';
        }
        if (str_starts_with($name, 'put') || str_starts_with($name, 'update')) {
            return 'PUT';
        }

        return 'POST';
    }

    /** @return array<string,mixed> */
    private function payload(ExampleItem $item): array
    {
        return [
            'id' => $item->id,
            'title' => $item->title,
            'method' => $item->verb,
            'needDocumentId' => $item->needDocumentId,
            'sortOrder' => $item->sortOrder,
        ];
    }

    /**
     * @param list<array<string,mixed>> $children
     * @return array<string,mixed>
     */
    private function &child(array &$children, string $title): array
    {
        foreach ($children as $i => $node) {
            if ($node['item'] === null && $node['title'] === $title) {
                return $children[$i];
            }
        }
        $children[] = ['title' => $title, 'item' => null, 'children' => []];

        return $children[count($children) - 1];
    }

    /**
     * @param array<string,mixed> $node
     * @return array<string,mixed>
     */
    private function sortNode(array $node): array
    {
        /** @var list<array<string,mixed>> $children */
        $children = $node['children'];
        usort($children, function (array $a, array $b): int {
            $aFolder = $a['item'] === null;
            $bFolder = $b['item'] === null;
            if ($aFolder && $bFolder) {
                return $this->childIndex($a['title']) <=> $this->childIndex($b['title']);
            }
            if ($aFolder) {
                return -1;
            }
            if ($bFolder) {
                return 1;
            }
            $byOrder = $a['item']['sortOrder'] <=> $b['item']['sortOrder'];

            return $byOrder !== 0 ? $byOrder : strcmp($a['title'], $b['title']);
        });

        $node['children'] = array_map(
            fn (array $c) => $c['item'] === null ? $this->sortNode($c) : $c,
            $children,
        );

        return $node;
    }

    private function rootIndex(string $title): int
    {
        $i = array_search($title, self::ROOT_ORDER, true);

        return $i === false ? PHP_INT_MAX : $i;
    }

    private function childIndex(string $title): int
    {
        return self::KNOWN_ORDER[$title] ?? PHP_INT_MAX;
    }
}
