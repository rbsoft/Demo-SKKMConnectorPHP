<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Работа с маркировкой',
    'title' => 'Проверка КМ',
    'sort' => 3,
    'guidOptional' => true,
    'needGuid' => true,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName,
        string $markingCode,
        float $markingQuantity,
        \RBSoftSkkm\Enums\MeasureOfQuantity $measureOfQuantity,
        int $fractionalQuantityNumerator,
        int $fractionalQuantityDenominator,
        \RBSoftSkkm\Enums\MarkingPlannedStatus $plannedStatus,
        bool $notSendToServer,
        bool $waitForResult
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;

        // Уникальный код запроса (Guid) коннектор генерирует сам
        // он понадобится для ConfirmKM. Заданный в поле Guid не используется.
        $kkm->NotSendToServer = $notSendToServer;
        // Ждать ответ ОИСМ в этом же вызове:
        $kkm->WaitForResult = $waitForResult;
        // КМ в Base64 (как в DataMatrix) для RequestKM:
        $kkm->MarkingCode = $markingCode;
        // Планируемый статус товара (таблица 105 ФФД) при продаже/возврате:
        $kkm->PlannedStatus = $plannedStatus;
        // Количество маркированного товара:
        $kkm->Quantity = $markingQuantity;
        // Единица измерения количества:
        $kkm->MeasureOfQuantity = $measureOfQuantity;
        // Числитель дробного количества (весовой товар):
        $kkm->FractionalQuantityNumerator = $fractionalQuantityNumerator;
        // Знаменатель дробного количества:
        $kkm->FractionalQuantityDenominator = $fractionalQuantityDenominator;
        if ($kkm->RequestKM())
        {
            echo "Связь с ОИСМ: " . ($kkm->IsmConnected ? 'True' : 'False') . "\n";
            echo "Проверка формата кода: " . ($kkm->FormatChecking ? 'True' : 'False') . "\n";
            echo "Проверка кода маркировки: " . ($kkm->Checking ? 'True' : 'False') . "\n";
            echo "Результат проверки: " . ($kkm->CheckingResult ? 'True' : 'False') . "\n";
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
