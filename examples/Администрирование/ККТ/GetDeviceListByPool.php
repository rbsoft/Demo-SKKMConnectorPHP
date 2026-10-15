<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Администрирование|ККТ',
    'title' => 'Список ККТ по пулу',
    'sort' => 1,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->poolName = 'pool';
        $kkm->getDeviceListByPool();

        if ($kkm->ok) {
            echo ("Устройств в пуле: " . count($kkm->devices) . "\n");
            foreach ($kkm->devices as $d)
                echo ("  {$d->deviceName} [{$d->driver?->name}], пул={$d->pool}, {$d->deviceStatusDescription}\n");
        } else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
