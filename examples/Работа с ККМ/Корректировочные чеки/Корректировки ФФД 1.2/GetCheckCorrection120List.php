<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Корректировочные чеки|Корректировки ФФД 1.2',
    'title' => 'Список чеков коррекции 1.2',
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->getCorrection120List();

        if ($kkm->ok) {
            echo ("Коррекций 1.2: " . count($kkm->corrections120) . "\n");
            foreach ($kkm->corrections120 as $c) {
                $processed = $c->isProcessed ? 'да' : 'нет';
                echo (
                    "  docId={$c->docId}, дата={$c->date}, тип={$c->taskType->name}\n" .
                    "    ФД={$c->docNumber}, № за смену={$c->docNumberInShift}, смена={$c->shiftNumber}, ФП={$c->fiscalSign}, ФН={$c->fn}\n" .
                    "    дата по часам ФН={$c->fiscalDate}, сумма={$c->sum}, СНО={$c->taxType->name}, позиций={$c->itemsCount}\n" .
                    "    коррекция: {$c->correctionDataType->name}, основание: {$c->correctionDataDescription}, " .
                    "дата: {$c->correctionDataDate}, предписание: {$c->correctionDataNumber}\n" .
                    "    оплата: наличными={$c->paymentsCash}, безнал={$c->paymentsElectronic}, аванс={$c->paymentsPrePaid}, " .
                    "кредит={$c->paymentsCredit}, встречное={$c->paymentsBarter}\n" .
                    "    кассир={$c->cashierName}, касса={$c->deviceName}, обработан={$processed}, код={$c->resultCode} {$c->resultDescription}\n");
            }
        } else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
