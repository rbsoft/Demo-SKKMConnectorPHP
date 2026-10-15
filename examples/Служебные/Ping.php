<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Служебные',
    'title' => 'Проверка доступности сервера',
    'sort' => 0,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->ping();

        if ($kkm->ok)
            echo (
                "Сервер доступен.\n" .
                "Продукт: {$kkm->serverProduct}\n" .
                "Версия сервера ККМ: {$kkm->serverVersion}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
