<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Кассовые смены',
    'title' => 'Закрыть смену',
    'sort' => 4,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName,
        string $cashierName,
        string $cashierVatin
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // ФИО кассира:
        $kkm->CashierName = $cashierName;
        // ИНН кассира (необязательно):
        $kkm->CashierVatin = $cashierVatin;
        // Закрываем смену на ККТ (формируется Z-отчёт)
        if ($kkm->CloseShift())
        {
            echo "Идентификатор документа: {$kkm->DocId}\n";
            echo "Адрес сайта уполномоченного органа(ФНС) в сети «Интернет»: {$kkm->FnFnsUrl}\n";
            echo "Серийный номер фискального накопителя: {$kkm->FnSerialNumber}\n";
            echo "Регистрационный номер ККТ: {$kkm->RnNumber}\n";
            echo "Номер смены: {$kkm->ShiftNumber}\n";
            echo "Время на сервере ККМ: {$kkm->ServerTime->format('d.m.Y H:i:s')}\n";
            echo "Дата и время документа по часам ФН: {$kkm->FiscalDatetime->format('d.m.Y H:i:s')}\n";
            echo "Сумма внесений: {$kkm->ShiftIncomeSum}\n";
            echo "Кол-во внесений: {$kkm->ShiftIncomeCount}\n";
            echo "Сумма выемок: {$kkm->ShiftOutcomeSum}\n";
            echo "Кол-во выемок: {$kkm->ShiftOutcomeCount}\n";
            foreach ($kkm->Counter as $counter)
                echo "Операция: {$counter->Operation} кол-во: {$counter->Count} сумма: {$counter->Sum} корр. кол-во: {$counter->SalesCorrectionCount} корр. сумма: {$counter->SalesCorrectionSum} наличные: {$counter->Cash} безнал: {$counter->Electronically} аванс: {$counter->Prepaid} кредит: {$counter->Credit} бартер: {$counter->Barter} скидка сумма: {$counter->DiscountSum} скидка кол-во: {$counter->DiscountCount} надбавка сумма: {$counter->AddingSum} надбавка кол-во: {$counter->AddingCount}\n";
            echo "Версия ФФД: {$kkm->DeviceFfdVersion}\n";
            echo "Версия ФФД ФН: {$kkm->DeviceFnFfdVersion}\n";
            echo "Часовая зона: {$kkm->DeviceTimeZone?->name}\n";
            echo "Фискальный режим: " . ($kkm->DeviceIsFiscal ? 'True' : 'False') . "\n";
            echo "Ширина чековой ленты: {$kkm->DeviceLineLength}\n";
            echo "Ширина чековой ленты в пикселях: {$kkm->DeviceLineLengthPixels}\n";
            echo "Тип устройства: {$kkm->DeviceClass?->name}\n";
            echo "Название модели ККТ: {$kkm->DeviceModel}\n";
            echo "Заводской номер ККТ: {$kkm->DeviceSerialNumber}\n";
            echo "Версия прошивки: {$kkm->DeviceFirmwareVersion}\n";
            echo "Версия конфигурации прошивки устройства: {$kkm->DeviceConfigurationVersion}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
