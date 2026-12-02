<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Корректировочные чеки|Корректировки ФФД 1.0.5',
    'title' => 'Список чеков коррекции 1.0.5',
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName,
        ?\DateTimeImmutable $fromDate,
        ?\DateTimeImmutable $toDate,
        int $shiftNumber,
        ?bool $isProcessed
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;

        // Период необязателен (пусто в панели — from/to не уходят):
        // FromDate/ToDate — начало и конец периода отбора. Без FromDate — до ToDate, без ToDate — с FromDate, без обоих — без отбора по дате.
        $kkm->FromDate = $fromDate; // начало периода отбора
        $kkm->ToDate = $toDate; // конец периода отбора
        // Смена и признак обработки необязательны:
        $kkm->ShiftNumber = $shiftNumber; // номер смены; 0 — без отбора по смене
        $kkm->IsProcessed = $isProcessed; // true — только обработанные, false — только необработанные, null — все

        // GetCorrection105List — запрашивает у Сервера ККМ список: чеки коррекции ФФД 1.0.5.
        if ($kkm->GetCorrection105List())
        {
            // ReportValues: каждая строка — одно поле ответа (Key — ключ поля, Value — значение,
            // Description — описание, если поле известно). Выводим все строки списка.
            foreach ($kkm->ReportValues as $report)
                echo "{$report->Key}: {$report->Value} — {$report->Description}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
