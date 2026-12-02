<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Работа с маркировкой',
    'title' => 'Результат ОИСМ',
    'sort' => 4,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // Получаем результат проверки кода маркировки в ОИСМ (для проверки, выполненной через RequestKM).
        // На вход нужно только имя ККТ; Guid проверки в запрос не передаётся и приходит в ответе.
        if ($kkm->GetProcessingKMResult())
        {
            echo "Уникальный идентификатор запроса: {$kkm->Guid}\n"; 
            echo "Итог проверки кода маркировки в ОИСМ: " . ($kkm->KmResult ? 'True' : 'False') . "\n"; 
            echo "Код результата: {$kkm->ResultCode}\n";
            echo "Статус информации о коде маркировки (тег 2109): {$kkm->StatusInfo}\n";
            echo "Код обработки запроса (тег 2105): {$kkm->HandleCode}\n";
            echo "Статус получения результата от ОИСМ: {$kkm->RequestStatus}\n"; 
            if ($kkm->CodeMarkInfo != null)
            {
                echo "КИ/КиЗ: {$kkm->CodeMarkInfo->Cis}\n";
                echo "Структура КИ/КиЗ валидна: " . ($kkm->CodeMarkInfo->Valid ? 'True' : 'False') . "\n";
                echo "Криптопроверка пройдена: " . ($kkm->CodeMarkInfo->Verified ? 'True' : 'False') . "\n";
                echo "КМ найден: " . ($kkm->CodeMarkInfo->Found ? 'True' : 'False') . "\n";
                echo "GTIN: {$kkm->CodeMarkInfo->Gtin}\n";
                echo "Товар продан: " . ($kkm->CodeMarkInfo->Sold ? 'True' : 'False') . "\n";
                echo "КМ заблокирован: " . ($kkm->CodeMarkInfo->IsBlocked ? 'True' : 'False') . "\n";
                echo "Текст ошибки: {$kkm->CodeMarkInfo->Message}\n";
            }

        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
