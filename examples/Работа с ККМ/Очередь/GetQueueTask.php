<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Очередь',
    'title' => 'Актуальный статус задачи',
    'run' => function (
        SkkmConnector $kkm,
        string $documentId
    ): SkkmConnector {

        // Идентификатор документа (DocId)
        $kkm->DocId = $documentId;

        // Запрашиваем актуальный статус задачи в очереди по DocId:
        if ($kkm->GetQueueTask())
        {
            echo "Идентификатор документа: {$kkm->DocId}\n";
            foreach ($kkm->ReportValues as $report)
                echo "{$report->Key}: {$report->Value} — {$report->Description}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
