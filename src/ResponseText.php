<?php

declare(strict_types=1);

namespace Skkm\Demo;

use Skkm\Connector\ServerKkm;

/**
 * Форматирование ответа в конверт {Result, Code, Description, Success}
 * (порт ResponseText.cs). Result включается только если сервер что-то вернул.
 */
final class ResponseText
{
    public static function format(ServerKkm $kkm): string
    {
        $envelope = [];

        if ($kkm->lastResult !== null) {
            $envelope['Result'] = $kkm->lastResult;
        }

        $envelope['Code'] = $kkm->errorCode;
        $envelope['Description'] = $kkm->errorDescription;
        $envelope['Success'] = $kkm->ok;

        return (string) json_encode(
            $envelope,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT
        );
    }
}
