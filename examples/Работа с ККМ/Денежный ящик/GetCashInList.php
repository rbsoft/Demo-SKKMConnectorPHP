<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Денежный ящик',
    'title' => 'Список внесений',
    'sort' => 4,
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
        $kkm->FromDate = $fromDate; // начало периода отбора; если не задано — без ограничения по началу
        $kkm->ToDate = $toDate; // конец периода отбора; если не задан — без ограничения по концу
        // Смена и признак обработки необязательны:
        $kkm->ShiftNumber = $shiftNumber; // номер смены; 0 — список без отбора по смене
        $kkm->IsProcessed = $isProcessed; // true — только обработанные, false — только необработанные, не задан — все

        // Запрашиваем список операций внесения наличных по заданным отборам:
        if ($kkm->GetCashInList())
        {
            // ReportValues — Key (ключ поля в ответе сервера, с индексом записи), Value (значение)
            // и Description (описание известных полей, например DocId, ShiftNumber, Sum).
            foreach ($kkm->ReportValues as $report)
                echo "{$report->Key}: {$report->Value} — {$report->Description}\n";


        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
