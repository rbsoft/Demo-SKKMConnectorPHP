<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Денежный ящик',
    'title' => 'Список внесений',
    'sort' => 4,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->getCashInList();

        if ($kkm->ok) {
            echo ("Внесений: " . count($kkm->cashIns) . "\n");
            foreach ($kkm->cashIns as $check)
                echo (
                    "docId: {$check->docId}, дата: {$check->date}\n" .
                    "  Сумма внесения: {$check->sum}, остаток наличных: {$check->cashSum}, ящик: {$check->drawerNumber}\n" .
                    "  ФД: {$check->docNumber}, № за смену: {$check->docNumberInShift}, смена: {$check->shiftNumber}, ФП: {$check->fiscalSign}\n" .
                    "  Дата по часам ФН: {$check->fiscalDate}, ФН: {$check->fn}\n" .
                    "  Кассир: {$check->cashierName}, ИНН: {$check->cashierVatin}\n" .
                    "  Касса: {$check->deviceName}, обработан: {$check->isProcessed}, код: {$check->resultCode} {$check->resultDescription}\n");
        } else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
