<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Администрирование|ККТ',
    'title' => 'Список ККТ по пулу',
    'sort' => 1,
    'run' => function (
        SkkmConnector $kkm,
        string $pool
    ): SkkmConnector {

        // Имя пула ККТ на сервере СККМ:
        $kkm->Pool = $pool;
        // Запрашиваем список устройств, входящих в указанный пул:
        if ($kkm->GetDeviceListByPool())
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
