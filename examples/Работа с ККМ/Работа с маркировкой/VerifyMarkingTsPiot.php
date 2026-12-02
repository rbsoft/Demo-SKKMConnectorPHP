<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Работа с маркировкой',
    'title' => 'Проверка КМ ТС ПИоТ',
    'sort' => 7,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName,
        string $codes
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;

        // Список КМ, несколько КМ перечисляем через запятую (коды маркировки — в кодировке Base64):
        $kkm->Codes = $codes;
        // Проверяем коды маркировки через ТС ПИоТ (в запрос передаются только имя ККТ и список кодов):
        if ($kkm->VerifyMarkingTsPiot())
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
