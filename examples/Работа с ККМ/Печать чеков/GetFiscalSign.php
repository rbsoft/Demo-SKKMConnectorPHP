<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Печать чеков',
    'title' => 'Фискальный признак',
    'sort' => 6,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName,
        int $checkNumber
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // Номер фискального документа (ФД) — по нему ищется фискальный признак:
        $kkm->CheckNumber = $checkNumber;
        // Запрашиваем фискальный признак (ФП) документа по его номеру (ФД):
        if ($kkm->GetFiscalSign())
        {
            echo "Фискальный признак чека: {$kkm->FiscalSign}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
