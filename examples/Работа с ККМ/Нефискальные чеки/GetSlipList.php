<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Нефискальные чеки',
    'title' => 'Список нефискальных документов',
    'sort' => 2,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->getSlipList();

        if ($kkm->ok) {
            echo ("Слипов: " . count($kkm->slips) . "\n");
            foreach ($kkm->slips as $c) {
                $processed = $c->isProcessed ? 'да' : 'нет';
                echo (
                    "  docId={$c->docId}, дата={$c->date}, тип={$c->taskType->name}\n" .
                    "    касса={$c->deviceName}, пул={$c->poolId}, терминал={$c->terminalId}\n" .
                    "    обработан={$processed}, код={$c->resultCode} {$c->resultDescription}, строк={$c->linesCount}\n");
            }
        } else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
