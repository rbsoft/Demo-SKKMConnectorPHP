<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Денежный ящик',
    'title' => 'Остаток в ящике',
    'sort' => 1,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->getCash();

        if ($kkm->ok)
            echo ("Остаток наличных: {$kkm->cashBalance}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
