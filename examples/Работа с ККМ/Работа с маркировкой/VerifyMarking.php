<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Работа с маркировкой',
    'title' => 'Проверка КМ (verify)',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->markingCodes = [];
        $kkm->markingCodes[] = "0104670540176099215'W9Um93dGVz";
        $kkm->verifyMarking();

        return $kkm;
    },
];
