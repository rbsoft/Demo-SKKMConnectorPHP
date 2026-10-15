<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Отчеты',
    'title' => 'Список отчётов расчётов',
    'sort' => 3,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->fromTo($fromDate, $toDate);
        $kkm->getReportSettlementList();

        if ($kkm->ok) {
            echo ("Отчётов о расчётах: " . count($kkm->shifts) . "\n");
            foreach ($kkm->shifts as $s)
                echo ("  смена {$s->shiftNumber}, docId={$s->docId}, дата={$s->date}, касса={$s->deviceName}, терминал={$s->terminalId}, код={$s->resultCode} {$s->resultDescription}\n");
        } else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
