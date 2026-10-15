<?php

declare(strict_types=1);

namespace Skkm\Demo;

/**
 * Извлекает тело замыкания примера (без обёртки function(...) и без $this)
 * для показа в панели «ЗАПРОС».
 */
final class ExampleSource
{
    public static function read(string $file, int $startLine): string
    {
        if (!is_file($file)) {
            return '';
        }
        // Разбиваем только по реальным переводам строк. Нельзя использовать `\R`
        // без флага `u`: в байтовом режиме он матчит одиночный байт 0x85 (NEL),
        // который является вторым байтом UTF-8 для «х» (0xD1 0x85) и ряда других
        // кириллических букв, из-за чего строка рвётся посреди символа.
        $lines = preg_split('/\r\n|\n|\r/', (string) file_get_contents($file)) ?: [];

        // Собираем текст замыкания от строки объявления до закрывающей скобки.
        $depth = 0;
        $started = false;
        $buf = '';
        for ($i = $startLine - 1, $n = count($lines); $i < $n; $i++) {
            $line = $lines[$i];
            $buf .= $line . "\n";
            $depth += substr_count($line, '{') - substr_count($line, '}');
            if (str_contains($line, '{')) {
                $started = true;
            }
            if ($started && $depth <= 0) {
                break;
            }
        }

        // Оставляем только тело: между первой { и последней }.
        $open = strpos($buf, '{');
        $close = strrpos($buf, '}');
        if ($open === false || $close === false || $close <= $open) {
            return self::unindent(trim($buf));
        }
        $body = substr($buf, $open + 1, $close - $open - 1);

        return self::unindent(trim($body, "\r\n"));
    }

    private static function unindent(string $text): string
    {
        $lines = explode("\n", $text);
        $pad = null;
        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }
            $indent = strlen($line) - strlen(ltrim($line, " \t"));
            $pad = $pad === null ? $indent : min($pad, $indent);
        }
        if (!$pad) {
            return rtrim($text);
        }

        return rtrim(implode("\n", array_map(
            static fn (string $line): string => strlen($line) >= $pad ? substr($line, $pad) : $line,
            $lines,
        )));
    }
}
