<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Работа с маркировкой',
    'title' => 'Подтвердить КМ',
    'sort' => 5,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName,
        string $guid,
        \RBSoftSkkm\Enums\KmConfirmationType $confirmationType
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // Guid запроса — уникальный идентификатор проверки КМ, которую подтверждаем (его создаёт RequestKM):
        $kkm->Guid = $guid;
        // Тип подтверждения (KmConfirmationType) — будет ли проверенный КМ включён в документ реализации:
        // Included — КМ включён в документ реализации (значение по умолчанию);
        // NotIncluded — КМ не включён в документ реализации.
        $kkm->ConfirmationType = $confirmationType;
        // Подтверждаем ранее проверенный КМ; действует только в рамках открытой сессии регистрации КМ:
        if ($kkm->ConfirmKM())
            echo "КМ подтвержден\n";
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
