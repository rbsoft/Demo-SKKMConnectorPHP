<?php

declare(strict_types=1);

namespace Skkm\Demo;

/**
 * Тело примера для панели «ЗАПРОС».
 */
final class ExampleSource
{
    public static function body(string $file, int $startLine, int $endLine): string
    {
        // Не `\R`: без флага `u` он режет UTF-8 на байте 0x85 (второй байт «х»).
        $lines = preg_split('/\r\n|\n|\r/', (string) file_get_contents($file)) ?: [];
        $lines = array_slice($lines, $startLine - 1, $endLine - $startLine + 1);
        while ($lines !== [] && !str_ends_with(rtrim((string) array_shift($lines)), '{')) {
        }
        array_pop($lines);
        $body = preg_replace('/\n[ \t]*return \$kkm;\s*$/', '', implode("\n", $lines)) ?? '';

        return self::unindent(trim($body, "\n"));
    }

    /** Создание коннектора + тело запроса, как в обычном клиентском коде. */
    public static function format(string $body): string
    {
        return "use RBSoftSkkm\\SkkmConnector;\n\n\$kkm = new SkkmConnector();\n".$body."\n";
    }

    private static function unindent(string $text): string
    {
        $lines = explode("\n", $text);
        $pad = PHP_INT_MAX;
        foreach ($lines as $line) {
            if (trim($line) !== '') {
                $pad = min($pad, strlen($line) - strlen(ltrim($line, " \t")));
            }
        }
        if ($pad === PHP_INT_MAX || $pad === 0) {
            return rtrim($text);
        }

        return rtrim(implode("\n", array_map(static fn (string $line): string => substr($line, $pad), $lines)));
    }
}
