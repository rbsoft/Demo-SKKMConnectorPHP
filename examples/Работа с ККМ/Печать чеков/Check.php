<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Печать чеков',
    'title' => 'Чек по id',
    'needDocumentId' => true,
    'sort' => 4,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->getCheck($documentId);

        if ($kkm->ok) {
            echo "Чек получен.\n"
                . "Идентификатор документа (docId): {$kkm->documentId}\n"
                . "Фискальный признак документа: {$kkm->fiscalSign}\n"
                . "Номер фискального документа (ФД): {$kkm->checkNumber}\n"
                . "Номер чека за смену: {$kkm->checkNumberInShift}\n"
                . "Номер смены: {$kkm->shiftNumber}\n"
                . "Сумма чека: {$kkm->checkSum}\n"
                . "Сдача: {$kkm->checkChange}\n"
                . "Дата по часам ФН: {$kkm->checkFiscalDate}\n"
                . "Кассир: {$kkm->checkCashierName}, ИНН: {$kkm->checkCashierVatin}\n"
                . "СНО: {$kkm->checkTaxType->name}\n"
                . "Версия ФФД: {$kkm->checkFfdVersion}\n"
                . "Замена ставки НДС: {$kkm->checkIsReplaceTax}\n"
                . "Позиций в чеке: {$kkm->checkItemsCount}\n"
                . "Покупатель: {$kkm->customerDetailInfo}\n"
                . "ИНН покупателя: {$kkm->customerDetailInn}\n"
                . "Эл. почта покупателя: {$kkm->customerDetailEmail}\n"
                . "Оплата наличными: {$kkm->paymentsCash}\n"
                . "Оплата безналичными: {$kkm->paymentsElectronic}\n"
                . "Предоплата: {$kkm->paymentsPrePaid}\n"
                . "Постоплата: {$kkm->paymentsCredit}\n"
                . "Встречное предоставление: {$kkm->paymentsBarter}\n"
                . "QR — сумма: {$kkm->qrDataAmount}, ФН: {$kkm->qrDataFn}, ФД: {$kkm->qrDataFd}, ФП: {$kkm->qrDataFp}\n"
                . "Организация: {$kkm->organizationInfo}\n"
                . "ИНН организации: {$kkm->organizationVatin}\n"
                . "Регистрационный номер ККТ: {$kkm->rnNumber}\n"
                . "Номер ФН: {$kkm->fnNumber}\n"
                . "Адрес сайта ФНС: {$kkm->fnsUrl}\n"
                . "ОФД: {$kkm->ofdName}\n"
                . "ИНН ОФД: {$kkm->ofdVatin}\n"
                . "Модель ККТ: {$kkm->deviceModel}\n"
                . "Заводской номер: {$kkm->deviceSerialNumber}\n"
                . "Версия прошивки: {$kkm->deviceFirmwareVersion}\n";

            // Позиции чека — список, перебираем вручную
            foreach ($kkm->checkItems as $item) {
                echo "  {$item->name}: кол-во={$item->quantity}, цена={$item->price}, сумма={$item->sum}\n"
                    . "    Ставка НДС: {$item->taxValue}, сумма НДС: {$item->taxSum}\n"
                    . "    Признак предмета расчёта: {$item->signCalculationObject?->name}\n"
                    . "    Признак способа расчёта: {$item->signMethodCalculation?->name}\n"
                    . "    Отдел: {$item->department}, мера количества: {$item->measureOfQuantity?->name}, акциз: {$item->exciseAmount}\n"
                    . "    Код маркировки: {$item->markingCode}";
                if ($item->imcCheckFlag || ($item->industryAttributeValue !== null && $item->industryAttributeValue !== '')) {
                    echo "\n    Проверка КМ: результат={$item->imcCheckResult}, статус ОК={$item->imcStatusInfo}, план. статус ОК={$item->imcEstimatedStatusCorrect}\n"
                        . "    Отраслевой реквизит: ФОИВ={$item->industryIdentifierFoiv}, док={$item->industryDocumentNumber} от {$item->industryDocumentDate}, значение={$item->industryAttributeValue}";
                }
                echo "\n";
            }
        } else {
            echo "Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}";
        }

        return $kkm;
    },
];
