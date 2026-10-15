<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Работа с ККМ|Кассовые смены',
    'title' => 'Открыть смену',
    'sort' => 0,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->setCashier($cashierName, $cashierVatin);
        $kkm->openShift();

        if ($kkm->ok)
            echo (
                "Смена открыта.\n" .
                "Идентификатор документа (docId): {$kkm->documentId}\n" .
                "Номер смены: {$kkm->shiftNumber}\n" .
                "Номер фискального документа (ФД): {$kkm->checkNumber}\n" .
                "Номер чека за смену: {$kkm->checkNumberInShift}\n" .
                "Состояние смены: {$kkm->currentShiftState?->name}\n" .
                "Остаток наличных: {$kkm->cashBalance}\n" .
                "Номер ФН: {$kkm->fnNumber}\n" .
                "Регистрационный номер ККТ: {$kkm->rnNumber}\n" .
                "Адрес сайта ФНС: {$kkm->fnsUrl}\n" .
                "Дата и время документа по часам ФН: {$kkm->fiscalDateTime}\n" .
                "Время на сервере ККМ: {$kkm->serverDateTime}\n" .
                "Срок действия ФН: {$kkm->fnValidityDate}\n" .
                "Остаток ресурса ФН в днях: {$kkm->fnDaysResources}\n" .
                "Количество непереданных в ОФД документов: {$kkm->backlogDocumentsCounter}\n" .
                "Номер первого непереданного документа: {$kkm->backlogDocumentFirstNumber}\n" .
                "Дата и время первого непереданного документа: {$kkm->backlogDocumentFirstDateTime}\n" .
                "Количество документов в смене: {$kkm->shiftDocumentsCount}\n" .
                "Номер чека закрытия смены: {$kkm->shiftClosingCheckNumber}\n" .
                "Модель ККТ: {$kkm->deviceModel}\n" .
                "Заводской номер ККТ: {$kkm->deviceSerialNumber}\n" .
                "Версия прошивки: {$kkm->deviceFirmwareVersion}\n" .
                "Версия конфигурации прошивки: {$kkm->deviceConfigurationVersion}\n" .
                "Версия ФФД: {$kkm->deviceFfdVersion}\n" .
                "Версия ФФД ФН: {$kkm->fnFfdVersion}\n" .
                "Тип устройства: {$kkm->deviceClass?->name}\n" .
                "Часовая зона устройства: {$kkm->deviceTimeZone}\n" .
                "Фискальный режим: {$kkm->isFiscal}\n" .
                "Ширина чековой ленты (символы): {$kkm->lineLength}\n" .
                "Ширина чековой ленты (пиксели): {$kkm->lineLengthPixels}\n" .
                "Критическая ошибка ФН: {$kkm->fnWarningsIsCriticalError}\n" .
                "Память ФН переполнена: {$kkm->fnWarningsIsMemoryOverflow}\n" .
                "Требуется срочная замена ФН: {$kkm->fnWarningsIsNeedReplacement}\n" .
                "Превышено время ожидания ОФД: {$kkm->fnWarningsIsOfdTimeout}\n" .
                "Исчерпан ресурс ФН: {$kkm->fnWarningsIsResourceExhausted}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
