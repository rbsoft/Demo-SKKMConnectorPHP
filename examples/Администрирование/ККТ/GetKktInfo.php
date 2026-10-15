<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Администрирование|ККТ',
    'title' => 'Информация о ККТ',
    'sort' => 2,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->getKktInfo();

        if ($kkm->ok)
            echo (
                "Информация о ККТ получена.\n" .
                "Версия сервера ККМ: {$kkm->serverVersion}\n" .
                "--- Устройство ---\n" .
                "Модель: {$kkm->deviceModel} ({$kkm->deviceModelName})\n" .
                "Заводской номер: {$kkm->deviceSerialNumber}\n" .
                "Прошивка: {$kkm->deviceFirmwareVersion}, конфигурация: {$kkm->deviceConfigurationVersion}\n" .
                "Версия ФФД ККТ: {$kkm->deviceFfdVersion}, ФФД ФН: {$kkm->fnFfdVersion}\n" .
                "Класс устройства: {$kkm->deviceClass?->name}, часовая зона: {$kkm->deviceTimeZone}\n" .
                "Фискальный режим: {$kkm->isFiscal}\n" .
                "Ширина строки: {$kkm->lineLength} симв. / {$kkm->lineLengthPixels} пикс.\n" .
                "Лицензий ККТ: " . count($kkm->deviceLicenses) . "\n" .
                "Драйвер: {$kkm->driverType}, версия {$kkm->driverVersion}, {$kkm->driverVendor}\n" .
                "--- Фискальный накопитель ---\n" .
                "Номер ФН: {$kkm->fnNumber}, версия: {$kkm->fnVersion}, исполнение: {$kkm->fnExecution}\n" .
                "Фаза жизни: {$kkm->fnLivePhase}\n" .
                "Срок действия ФН: {$kkm->fnValidityDate} (осталось дней: {$kkm->fnDaysResources})\n" .
                "РНМ: {$kkm->rnNumber}\n" .
                "Организация: {$kkm->organizationInfo}, ИНН: {$kkm->organizationVatin}\n" .
                "Адрес расчётов: {$kkm->fnSaleAddress}\n" .
                "Место расчётов: {$kkm->fnSaleLocation}\n" .
                "СНО (код): {$kkm->fnTaxVariant}, признак агента: {$kkm->fnSignOfAgent}\n" .
                "Номер автомата: {$kkm->fnAutomaticNumber}\n" .
                "Почта отправителя: {$kkm->fnSenderEmail}\n" .
                "Адрес сайта ФНС: {$kkm->fnsUrl}\n" .
                "Задан сервер обновления ключей: {$kkm->fnContainsKeysUpdaterServerUri}\n" .
                "Фискализаций: {$kkm->fnFiscalizationsCount}, осталось: {$kkm->fnFiscalizationsFree}\n" .
                "Последняя фискализация: {$kkm->fnFiscalizationDateTime}, ФД {$kkm->fnFiscalizationDocumentNumber}, причина {$kkm->fnReasonCode}\n" .
                "ОФД: {$kkm->ofdName}, ИНН: {$kkm->ofdVatin}, {$kkm->ofdHost}:{$kkm->ofdPort}\n" .
                "--- Статус ---\n" .
                "Номер смены: {$kkm->statusShiftNumber}\n" .
                "Номер последнего ФД: {$kkm->statusDocNumber}\n" .
                "Смена открыта: {$kkm->statusIsShiftOpened}, истекла: {$kkm->statusIsShiftExpired}\n" .
                "Время ПК: {$kkm->statusComputerTime}, время ККТ: {$kkm->statusDeviceTime}\n" .
                "Состояние смены: {$kkm->currentShiftState?->name}\n" .
                "Непереданных в ОФД: {$kkm->backlogDocumentsCounter}\n" .
                "--- Режимы ФН ---\n" .
                "Маркировка: {$kkm->fnModesIsMarking}\n" .
                "Подакцизные товары: {$kkm->fnModesIsSaleExcisableGoods}\n" .
                "БСО: {$kkm->fnModesIsBsoSign}\n" .
                "Автономный режим: {$kkm->fnModesIsOfflineMode}\n" .
                "Расчёты в интернете: {$kkm->fnModesIsCalcOnlineSign}\n" .
                "Услуги: {$kkm->fnModesIsServiceSign}\n" .
                "Общепит: {$kkm->fnModesIsCateringServices}\n" .
                "Опт: {$kkm->fnModesIsWholesaleTrade}\n" .
                "Шифрование: {$kkm->fnModesIsDataEncryption}\n" .
                "Автоматический принтер: {$kkm->fnModesIsPrinterAutomatic}\n" .
                "Автоматический режим: {$kkm->fnModesIsAutomaticMode}\n" .
                "Торговый автомат: {$kkm->fnModesIsVendingMachine}\n" .
                "Азартные игры: {$kkm->fnModesIsSignOfGambling}\n" .
                "Лотереи: {$kkm->fnModesIsSignOfLottery}\n" .
                "Ломбард: {$kkm->fnModesIsPawnshop}\n" .
                "Страхование: {$kkm->fnModesIsAssurance}\n" .
                "--- Предупреждения ФН ---\n" .
                "Критическая ошибка: {$kkm->fnWarningsIsCriticalError}\n" .
                "Память переполнена: {$kkm->fnWarningsIsMemoryOverflow}\n" .
                "Требуется замена: {$kkm->fnWarningsIsNeedReplacement}\n" .
                "Таймаут ОФД: {$kkm->fnWarningsIsOfdTimeout}\n" .
                "Исчерпан ресурс: {$kkm->fnWarningsIsResourceExhausted}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
