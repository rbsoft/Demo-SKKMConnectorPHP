<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;
use Skkm\Connector\Dto\Enums\KmConfirmationType;

return [
    'group' => 'Работа с ККМ|Работа с маркировкой',
    'title' => 'Подтвердить КМ',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->requestKmGuid = 'guid-из-проверки-КМ';
        $kkm->confirmationType = KmConfirmationType::Included;
        $kkm->confirmKm();

        return $kkm;
    },
];
