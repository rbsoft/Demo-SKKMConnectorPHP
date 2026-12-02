<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Кассовые смены',
    'title' => 'Список закрытий смен',
    'sort' => 7,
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
        $kkm->FromDate = $fromDate; // начало периода отбора (если не задано — список до ToDate или все документы)
        $kkm->ToDate = $toDate; // конец периода отбора (если не задан — список с FromDate или все документы)
        // Смена и признак обработки необязательны:
        $kkm->ShiftNumber = $shiftNumber; // номер смены; 0 — без отбора по номеру
        $kkm->IsProcessed = $isProcessed; // null — без отбора; true — только обработанные, false — только необработанные

        // Запрашиваем список документов закрытия смен по заданным условиям отбора:
        if ($kkm->GetCloseShiftList())
        {
            // ReportValues — таблица значений ответа. Выводим по строке на значение: Key — ключ поля ответа,
            // Value — значение, Description — описание поля (для известных полей).
            foreach ($kkm->ReportValues as $report)
                echo "{$report->Key}: {$report->Value} — {$report->Description}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
