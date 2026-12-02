<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Администрирование|ККТ',
    'title' => 'Список ККМ',
    'sort' => 0,
    'run' => function (
        SkkmConnector $kkm
    ): SkkmConnector {

        // Запрашиваем список ККТ, зарегистрированных на Сервере ККМ:
        if ($kkm->GetDeviceList())
        {
            // Для каждой ККТ выводим имя, тип драйвера (DeviceType) и описание статуса.
            foreach ($kkm->DeviceList as $kkt)
                echo "Имя ККТ: {$kkt->DeviceName} Драйвер: {$kkt->Driver?->name} Статус: {$kkt->DeviceStatusDescription}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
