<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Администрирование|ККТ',
    'title' => 'Список пулов',
    'sort' => 12,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->getPoolList();

        if ($kkm->ok) {
            echo ("Пулов: " . count($kkm->pools) . "\n");
            foreach ($kkm->pools as $p)
                echo ("  {$p}\n");
        } else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
