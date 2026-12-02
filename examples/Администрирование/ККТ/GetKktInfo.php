<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Администрирование|ККТ',
    'title' => 'Информация о ККТ',
    'sort' => 2,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;

        // Получаем данные ККТ:
        if ($kkm->GetKktInfo())
        {
            echo "Версия ФФД: {$kkm->DeviceFfdVersion}\n";
            echo "Версия ФФД ФН: {$kkm->DeviceFnFfdVersion}\n";
            echo "Часовая зона: {$kkm->DeviceTimeZone?->name}\n";
            echo "Фискальный режим: " . ($kkm->DeviceIsFiscal ? 'True' : 'False') . "\n";
            echo "Ширина чековой ленты: {$kkm->DeviceLineLength}\n";
            echo "Ширина чековой ленты в пикселях: {$kkm->DeviceLineLengthPixels}\n";
            echo "Тип устройства: {$kkm->DeviceClass?->name}\n";
            echo "Заводской номер ККТ: {$kkm->DeviceSerialNumber}\n";
            echo "Версия прошивки: {$kkm->DeviceFirmwareVersion}\n";
            echo "Версия конфигурации прошивки устройства: {$kkm->DeviceConfigurationVersion}\n";
            foreach ($kkm->KktLicenses as $license)
                echo "Лицензия: {$license->Name} №{$license->Number} с {$license->ValidFrom->format('d.m.Y H:i:s')} по {$license->ValidUntil->format('d.m.Y H:i:s')} версия {$license->UnitVersion} {$license->Description} активна: " . ($license->IsActive ? 'True' : 'False') . "\n";
            echo "Тип драйвера: {$kkm->DriverType}\n";
            echo "Версия драйвера: {$kkm->DriverVendor}\n";
            echo "Данные поставщика: {$kkm->DriverVersion}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
