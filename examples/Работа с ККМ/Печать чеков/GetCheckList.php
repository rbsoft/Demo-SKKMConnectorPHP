<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Печать чеков',
    'title' => 'Список чеков за смену',
    'sort' => 5,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->fromTo($fromDate, $toDate);

        $kkm->getCheckList(72);

        if ($kkm->ok) {
            echo "Найдено чеков: " . count($kkm->checks) . "\n";
            foreach ($kkm->checks as $check) {
                echo "ФД={$check->docNumber}, ФП={$check->fiscalSign}, смена={$check->shiftNumber}, "
                    . "№ за смену={$check->docNumberInShift}, сумма={$check->sum}, дата={$check->fiscalDate}, "
                    . "СНО={$check->taxType->name}, кассир={$check->cashierName}, docId={$check->docId}\n"
                    . "  Организация: {$check->organizationInfo}, ИНН: {$check->organizationVatin}, ОФД: {$check->ofdName}\n"
                    . "  QR: сумма={$check->qrDataAmount}, ФН={$check->qrDataFn}, ФД={$check->qrDataFd}, ФП={$check->qrDataFp}\n"
                    . "  Оплата: наличными={$check->paymentsCash}, безнал={$check->paymentsElectronic}, позиций={$check->itemsCount}\n";

                foreach ($check->items as $item) {
                    echo "    {$item->name}: {$item->quantity} × {$item->price} = {$item->sum}, НДС={$item->taxValue}, сумма НДС={$item->taxSum}\n";
                    if (($item->markingCode !== null && $item->markingCode !== '') || $item->imcCheckFlag) {
                        echo "      КМ={$item->markingCode}, проверка={$item->imcCheckResult}, отрасл.реквизит={$item->industryAttributeValue}\n";
                    }
                }
            }
        } else {
            echo "Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}";
        }

        return $kkm;
    },
];
