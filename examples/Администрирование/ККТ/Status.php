<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Администрирование|ККТ',
    'title' => 'Статус ККМ',
    'sort' => 7,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->getStatus();

        if ($kkm->ok)
            echo (
                "Статус ККТ получен.\n" .
                "Номер смены: {$kkm->statusShiftNumber}\n" .
                "Номер последнего ФД: {$kkm->statusDocNumber}\n" .
                "Номер ФД за смену: {$kkm->statusDocNumberInShift}\n" .
                "Состояние смены: {$kkm->currentShiftState?->name}\n" .
                "Смена открыта: {$kkm->statusIsShiftOpened}, истекла: {$kkm->statusIsShiftExpired}\n" .
                "Время открытия смены: {$kkm->statusOpenShiftTime}\n" .
                "Наличные в ящике: {$kkm->statusCashSum}\n" .
                "Сумма за смену: {$kkm->statusTotalSum}\n" .
                "Время ПК: {$kkm->statusComputerTime}\n" .
                "Время ККТ: {$kkm->statusDeviceTime}\n" .
                "Ширина строки: {$kkm->lineLength} симв. / {$kkm->lineLengthPixels} пикс.\n" .
                "--- Состояние устройства ---\n" .
                "Фискальный режим: {$kkm->statusIsFiscal}\n" .
                "ФН присутствует: {$kkm->statusIsFnPresent}, ошибка ФН: {$kkm->statusIsFnError}\n" .
                "ОФД недоступен: {$kkm->statusIsOfdDisconnected}\n" .
                "ИСМ недоступна: {$kkm->statusIsIsmDisconnected}\n" .
                "Денежный ящик открыт: {$kkm->statusIsDrawerOpened}\n" .
                "Чековая лента есть: {$kkm->statusIsCheckPaperPresent}\n" .
                "Контрольная лента есть: {$kkm->statusIsControlPaperPresent}\n" .
                "Крышка открыта: {$kkm->statusIsCoverOpened}\n" .
                "Аккумулятор разряжен: {$kkm->statusIsBatteryLow}\n" .
                "Открыт документ: {$kkm->statusIsOpenDocument}\n" .
                "Ожидание продолжения печати: {$kkm->statusIsWaitContinuePrint}\n" .
                "Касса занята: {$kkm->statusIsBusy}, задание: {$kkm->statusTaskId}\n" .
                "Ошибка устройства: {$kkm->statusError}, код {$kkm->statusErrorCode} {$kkm->statusErrorCodeDescription}\n" .
                "Режим драйвера: {$kkm->statusDriverMode} {$kkm->statusDriverModeDescription}\n" .
                "Подрежим драйвера: {$kkm->statusDriverAdvancedMode} {$kkm->statusDriverAdvancedModeDescription}\n" .
                "--- Очередь ОФД ---\n" .
                "Непереданных документов: {$kkm->backlogDocumentsCounter}\n" .
                "Первый непереданный: №{$kkm->backlogDocumentFirstNumber} от {$kkm->backlogDocumentFirstDateTime}\n" .
                "--- Обмен с ИСМ ---\n" .
                "Адрес ИСМ: {$kkm->ismAddress}:{$kkm->ismPort}\n" .
                "Непереданных уведомлений: {$kkm->ismBacklogDocumentsCounter}\n" .
                "Первое непереданное: №{$kkm->ismBacklogDocumentFirstNumber} от {$kkm->ismBacklogDocumentFirstDateTime}\n" .
                "Последнее успешное подключение: {$kkm->ismLastSuccessConnectionDateTime}\n" .
                "Ошибка: команда ФН {$kkm->ismErrorFnCommandCode}, документ №{$kkm->ismErrorDocumentNumber}\n" .
                "  ФН: {$kkm->ismErrorFnCode} {$kkm->ismErrorFnDescription}\n" .
                "  Сеть: {$kkm->ismErrorNetworkCode} {$kkm->ismErrorNetworkDescription}\n" .
                "  ИСМ: {$kkm->ismErrorIsmCode} {$kkm->ismErrorIsmDescription}\n" .
                "--- Предупреждения ФН ---\n" .
                "Критическая ошибка: {$kkm->fnWarningsIsCriticalError}\n" .
                "Память переполнена: {$kkm->fnWarningsIsMemoryOverflow}\n" .
                "Требуется замена: {$kkm->fnWarningsIsNeedReplacement}\n" .
                "Таймаут ОФД: {$kkm->fnWarningsIsOfdTimeout}\n" .
                "Исчерпан ресурс: {$kkm->fnWarningsIsResourceExhausted}\n" .
                "--- Лицензия ---\n" .
                "Статус лицензии: {$kkm->licenseStatus}, обновлена: {$kkm->licenseUpdated}\n" .
                "Код: {$kkm->licenseCode}, конечный пользователь: {$kkm->licenseIsEndUser}\n" .
                "Активирована: {$kkm->licenseIsActivated}, заблокирована: {$kkm->licenseIsBlocked} ({$kkm->licenseBlockDate})\n" .
                "Выдана: {$kkm->licenseDate}, действует до: {$kkm->licenseExpired}, обновления до: {$kkm->licenseUpdateExpired}\n" .
                "Лимит установок: {$kkm->licenseLimitInstalls}, лимит объектов: {$kkm->licenseLimitObjects}, " .
                "нужна активация объекта: {$kkm->licenseNeedObjectActivation}");
        else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
