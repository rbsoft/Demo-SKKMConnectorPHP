<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Кассовые смены',
    'title' => 'Список X-отчётов',
    'sort' => 11,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->fromTo($fromDate, $toDate);
        $kkm->getReportXList();

        if ($kkm->ok) {
            echo ("X-отчётов: " . count($kkm->shifts) . "\n");
            foreach ($kkm->shifts as $s)
                echo ("  смена {$s->shiftNumber}, docId={$s->docId}, дата={$s->date}, касса={$s->deviceName}, терминал={$s->terminalId}, код={$s->resultCode} {$s->resultDescription}\n");
        } else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
