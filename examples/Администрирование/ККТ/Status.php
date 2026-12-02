<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Администрирование|ККТ',
    'title' => 'Статус ККМ',
    'sort' => 7,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // Запрашиваем расширенный статус ККТ:
        if ($kkm->GetStatus())
        {
            echo "Фискальный режим: " . ($kkm->DeviceIsFiscal ? 'True' : 'False') . "\n";
            echo "Не доступна информационная система маркировки: " . ($kkm->IsIsmDisconnected ? 'True' : 'False') . "\n";
            echo "Не доступен оператор информационной системы маркировки, оператор фискальных данн: " . ($kkm->IsOfdDisconnected ? 'True' : 'False') . "\n";
            echo "Находится ли фискальный накопитель в состоянии ошибки: " . ($kkm->IsFnError ? 'True' : 'False') . "\n";
            echo "Номер чека: {$kkm->CheckNumber}\n";
            echo "Сумма выручки: {$kkm->TotalSum}\n";
            echo "Время открытия кассовой смены: {$kkm->OpenShiftDate?->format('d.m.Y H:i:s')}\n";
            echo "Смена открыта: " . ($kkm->IsShiftOpened ? 'True' : 'False') . "\n";
            echo "Смена истекла: " . ($kkm->IsShiftExpired ? 'True' : 'False') . "\n";
            echo "Код ошибки: {$kkm->ErrorCode}\n";
            echo "Описание ошибки устройства по данным драйвера: {$kkm->ErrorCodeDescription}\n";
            echo "Ширина чековой ленты в символах: {$kkm->DeviceLineLength}\n";
            echo "Статус лицензии Сервера ККМ: {$kkm->LicenseStatus?->name}\n";
            echo "Состояние смены: {$kkm->ShiftState?->name}\n";
            echo "Сумма наличных в денежном ящике: {$kkm->CashBalance}\n";
            echo "Номер смены: {$kkm->ShiftNumber}\n";
            echo "Присутствует ли фискальный накопитель: " . ($kkm->IsFnPresent ? 'True' : 'False') . "\n";
            echo "Открыт денежный ящик: " . ($kkm->IsDrawerOpened ? 'True' : 'False') . "\n";
            echo "Наличие чековой ленты: " . ($kkm->IsCheckPaperPresent ? 'True' : 'False') . "\n";
            echo "Наличие контрольной ленты: " . ($kkm->IsControlPaperPresent ? 'True' : 'False') . "\n";
            echo "Критическая ошибка ФН: " . ($kkm->FnWarningsIsCriticalError ? 'True' : 'False') . "\n";
            echo "Память ФН переполнена: " . ($kkm->FnWarningsIsMemoryOverflow ? 'True' : 'False') . "\n";
            echo "Исчерпан ресурс ФН: " . ($kkm->FnWarningsIsResourceExhausted ? 'True' : 'False') . "\n";
            echo "Требуется срочная замена ФН: " . ($kkm->FnWarningsIsNeedReplacement ? 'True' : 'False') . "\n";
            echo "Превышено время ожидания ответа от ОФД: " . ($kkm->FnWarningsIsOfdTimeout ? 'True' : 'False') . "\n";
            echo "Время получения данных, время на Сервере ККМ: {$kkm->ServerTime->format('d.m.Y H:i:s')}\n";
            echo "Время в часах устройства: {$kkm->DeviceTime->format('d.m.Y H:i:s')}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
