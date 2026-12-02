<?php

use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Служебные',
    'title' => 'Статус задания',
    'sort' => 2,
    'run' => function (
        SkkmConnector $kkm,
        string $documentId
    ): SkkmConnector {

        // Идентификатор документа (DocId) задания
        $kkm->DocId = $documentId;

        // Запрашиваем статус выполнения задания по DocId (результат приходит сразу в ответе):
        if ($kkm->GetTaskStatus())
        {
            echo "Имя устройства: {$kkm->DeviceName}\n";
            echo "Идентификатор документа: {$kkm->DocId}\n";
            echo "Дата и время постановки задания в обработку: {$kkm->DateTime?->format('d.m.Y H:i:s')}\n";
            echo "Статус отправки: {$kkm->SentToPrint?->name}\n"; 
            echo "Позиция задания в очереди на момент запроса: {$kkm->NumberInQueue}\n";
            echo "Размер очереди: {$kkm->QueueSize}\n";
            echo "Идентификатор пула: {$kkm->PoolId}\n";
            echo "Номер смены: {$kkm->ShiftNumber}\n";
            echo "Номер чека: {$kkm->CheckNumber}\n";
            echo "Тип чека: {$kkm->TaskType?->name}\n"; 
            echo "Фискальный признак чека: {$kkm->FiscalSign}\n";
            echo "Название организации: {$kkm->OrganizationInfo}\n";
            echo "Заводской номер ККТ: {$kkm->DeviceSerialNumber}\n";
            echo "ИНН организации: {$kkm->FnVatin}\n";
            echo "ФИО кассира: {$kkm->CashierName}\n";
            echo "Регистрационный номер ККТ: {$kkm->RnNumber}\n";
            echo "Фискальный накопитель: {$kkm->FnSerialNumber}\n";
            echo "Адрес сайта уполномоченного органа (ФНС) в сети «Интернет»: {$kkm->FnFnsUrl}\n";
            echo "Наименование провайдера ОФД: {$kkm->FnOfdName}\n";
            echo "ИНН провайдера ОФД: {$kkm->FnOfdVatin}\n";
        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
