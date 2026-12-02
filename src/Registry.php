<?php

declare(strict_types=1);

namespace Skkm\Demo;

use Closure;
use FilesystemIterator;
use RBSoftSkkm\SkkmConnector;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionFunction;
use RuntimeException;
use SplFileInfo;

/**
 * Примеры коллекции.
 */
final class Registry
{
    private const ROOT_ORDER = ['Авторизация', 'Служебные', 'Администрирование', 'Работа с ККМ'];

    private const FOLDER_ORDER = [
        'ККТ' => 0, 'Служба' => 1,
        'Кассовые смены' => 0, 'Отчеты' => 1, 'Печать чеков' => 2, 'Примеры чеков' => 0,
        'Корректировочные чеки' => 3, 'Корректировки ФФД 1.0.5' => 0, 'Корректировки ФФД 1.2' => 1,
        'Денежный ящик' => 4, 'Нефискальные чеки' => 5, 'Очередь' => 6, 'Работа с маркировкой' => 7,
    ];

    /** Поля панели, которые ищем в исходнике примера. */
    private const PANEL_FIELDS = [
        'cashierName', 'cashierVatin', 'documentId', 'fromDate', 'toDate', 'filePath',
        'pool', 'checkNumber', 'cashAmount', 'guid', 'confirmationType', 'codes',
        'shiftNumber', 'isProcessed', 'markingCode', 'markingQuantity', 'measureOfQuantity',
        'fractionalQuantityNumerator', 'fractionalQuantityDenominator',
        'plannedStatus', 'notSendToServer', 'waitForResult',
    ];

    /** @var array<string,string> */
    private array $files = [];

    /** @var array<string,ExampleItem> */
    private array $items = [];

    public function __construct(string $examplesDir)
    {
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($examplesDir, FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            if ($file instanceof SplFileInfo && $file->getExtension() === 'php') {
                $this->files[$file->getBasename('.php')] = $file->getPathname();
            }
        }
    }

    public function get(string $id): ?ExampleItem
    {
        if (!isset($this->files[$id])) {
            return null;
        }

        return $this->items[$id] ??= self::load($id, $this->files[$id]);
    }

    /** @return list<array<string,mixed>> */
    public function tree(): array
    {
        $root = self::folder('');
        foreach (array_keys($this->files) as $id) {
            $item = $this->get($id);
            if ($item !== null) {
                $root = self::insert($root, $item->groupPath ?: ['Прочее'], $item);
            }
        }
        $roots = array_values($root['folders']);
        usort($roots, static fn (array $a, array $b): int => self::index(self::ROOT_ORDER, $a['title'])
            <=> self::index(self::ROOT_ORDER, $b['title']));

        return array_map(self::export(...), $roots);
    }

    public function run(ExampleItem $item, ConnectionSettings $settings): SkkmConnector
    {
        $sample = new Sample();
        $settings->applyTo($sample, Connector::instance());

        return $item->invoke($sample);
    }

    private static function load(string $id, string $file): ExampleItem
    {
        $def = require $file;
        if (!is_array($def) || !($def['run'] ?? null) instanceof Closure) {
            throw new RuntimeException("Файл примера {$file} должен возвращать массив с замыканием run.");
        }
        $closure = new ReflectionFunction($def['run']);
        $body = ExampleSource::body($file, (int) $closure->getStartLine(), (int) $closure->getEndLine());
        preg_match_all('/\$kkm->(\w+)\(/', $body, $calls);

        // Только тело примера — не сигнатура замыкания (там перечислены все поля Sample).
        $fields = [];
        foreach (self::PANEL_FIELDS as $field) {
            if (preg_match('/(?<![.\w])\$'.$field.'\b/', $body) === 1) {
                $fields[$field] = true;
            }
        }
        // RequestKM не пишет guid в коде, но поле нужно для ConfirmKM после ответа.
        if (($def['needGuid'] ?? false) === true) {
            $fields['guid'] = true;
        }

        return new ExampleItem(
            id: $id,
            groupPath: array_values(array_filter(array_map('trim', explode('|', (string) ($def['group'] ?? ''))))),
            title: (string) ($def['title'] ?? $id),
            sortOrder: (int) ($def['sort'] ?? PHP_INT_MAX),
            call: (string) (end($calls[1]) ?: $id),
            fields: $fields,
            documentIdOptional: ($def['documentIdOptional'] ?? false) === true,
            guidOptional: ($def['guidOptional'] ?? false) === true,
            source: ExampleSource::format($body),
            run: $def['run'],
        );
    }

    /** @return array{title:string,folders:array<string,array<string,mixed>>,items:list<ExampleItem>} */
    private static function folder(string $title): array
    {
        return ['title' => $title, 'folders' => [], 'items' => []];
    }

    /**
     * @param array<string,mixed> $node
     * @param list<string> $path
     * @return array<string,mixed>
     */
    private static function insert(array $node, array $path, ExampleItem $item): array
    {
        if ($path === []) {
            $node['items'][] = $item;

            return $node;
        }
        $title = array_shift($path);
        $node['folders'][$title] = self::insert($node['folders'][$title] ?? self::folder($title), $path, $item);

        return $node;
    }

    /** @param array<string,mixed> $node @return array<string,mixed> */
    private static function export(array $node): array
    {
        $folders = array_values($node['folders']);
        usort($folders, static fn (array $a, array $b): int => (self::FOLDER_ORDER[$a['title']] ?? PHP_INT_MAX)
            <=> (self::FOLDER_ORDER[$b['title']] ?? PHP_INT_MAX));
        $items = $node['items'];
        usort($items, static fn (ExampleItem $a, ExampleItem $b): int => ($a->sortOrder <=> $b->sortOrder)
            ?: strcmp($a->title, $b->title));

        return [
            'title' => $node['title'],
            'children' => [
                ...array_map(self::export(...), $folders),
                ...array_map(static fn (ExampleItem $item): array => ['item' => $item->payload()], $items),
            ],
        ];
    }

    /** @param list<string> $order */
    private static function index(array $order, string $title): int
    {
        $index = array_search($title, $order, true);

        return $index === false ? PHP_INT_MAX : $index;
    }
}
