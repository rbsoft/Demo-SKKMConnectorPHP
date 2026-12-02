<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Печать чеков',
    'title' => 'Список чеков',
    'sort' => 5,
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
        // FromDate — начало отбора, ToDate — конец отбора (формат дат в запросе: гггг-мм-дд).
        // Если не задать начало, вернутся чеки до ToDate (или все); если не задать конец — чеки с FromDate (или все).
        $kkm->FromDate = $fromDate;
        $kkm->ToDate = $toDate;
        // Смена и признак обработки необязательны:
        // ShiftNumber — номер смены; 0 — без отбора по номеру смены.
        $kkm->ShiftNumber = $shiftNumber;
        // IsProcessed — признак обработки: true — только обработанные, false — только необработанные, null — все.
        $kkm->IsProcessed = $isProcessed;

        // Запрашиваем список чеков по заданным отборам:
        if ($kkm->GetCheckList())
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
