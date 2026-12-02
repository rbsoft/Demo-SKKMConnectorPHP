<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Работа с маркировкой',
    'title' => 'Проверка КМ',
    'sort' => 6,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName,
        string $codes
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;

        // Список КМ (Cis/DataMatrix), несколько КМ перечисляем через запятую (коды маркировки — в кодировке Base64):
        $kkm->Codes = $codes;
        // Проверяем коды маркировки через API Честного Знака (в запрос передаются только имя ККТ и список кодов):
        if ($kkm->VerifyMarking())
        {
            // ReportValues: каждая строка — одно поле ответа (Key — ключ поля, Value — значение,
            // Description — описание, если поле известно). Выводим все строки списка.
            // Результат по каждому коду также доступен в $kkm->MarkingCodes.
            foreach ($kkm->ReportValues as $report)
            {
                echo ($report->Description === ''
                    ? "{$report->Key}: {$report->Value}"
                    : "{$report->Key}: {$report->Value} — {$report->Description}") . "\n";
            }
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
