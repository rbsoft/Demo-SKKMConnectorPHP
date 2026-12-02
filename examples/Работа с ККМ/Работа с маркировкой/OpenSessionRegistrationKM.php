<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Работа с маркировкой',
    'title' => 'Открыть сессию КМ',
    'sort' => 1,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // Открываем на ККТ сессию регистрации (проверки) кодов маркировки (КМ).
        // Подтверждение КМ (ConfirmKM) действует только в рамках открытой сессии.
        if ($kkm->OpenSessionRegistrationKM())
            echo "Сессия регистрации КМ открыта\n";
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
