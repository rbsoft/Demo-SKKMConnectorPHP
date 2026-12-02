<?php

use RBSoftSkkm\Enums\BarcodeType;
use RBSoftSkkm\Enums\CheckType;
use RBSoftSkkm\Enums\MeasureOfQuantity;
use RBSoftSkkm\Enums\PrintAlignment;
use RBSoftSkkm\Enums\SignCalculationObject;
use RBSoftSkkm\Enums\SignMethodCalculation;
use RBSoftSkkm\Enums\TaxRate;
use RBSoftSkkm\Enums\TaxSystem;
use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Печать чеков|Примеры чеков',
    'title' => 'Штрихкоды',
    'sort' => 29,
    'run' => function (
        SkkmConnector $kkm,
        string $deviceName,
        string $cashierName,
        string $cashierVatin
    ): SkkmConnector {

        // Имя ККТ:
        $kkm->DeviceName = $deviceName;
        // ФИО кассира:
        $kkm->CashierName = $cashierName;
        // ИНН кассира:
        $kkm->CashierVatin = $cashierVatin;
        $kkm->NewCheck(CheckType::Sale, TaxSystem::Osn);

        $kkm->AddPosition(
            "Вода 1л.",
            1,
            1,
            1,
            TaxRate::Vat0, // НДС 0%
            SignCalculationObject::Goods, // предмет расчёта - товар
            SignMethodCalculation::FullPayment, // способ расчёта - полный расчёт
            MeasureOfQuantity::Piece); // мера количества - штуки

        $kkm->AddBarcode(BarcodeType::QR, "aHR0cHM6Ly9zaG9wLnJ1L2NoZWNr", PrintAlignment::Center);
        $kkm->AddBarcode(BarcodeType::EAN13, "4601234567890", PrintAlignment::Center);
        $kkm->AddBarcode(BarcodeType::EAN8, "46012346", PrintAlignment::Center);
        $kkm->AddBarcode(BarcodeType::CODE128, "ABC-12345", PrintAlignment::Center);
        $kkm->AddBarcode(BarcodeType::CODE39, "CODE39-TEST", PrintAlignment::Center);
        $kkm->AddBarcode(BarcodeType::CODE93, "CODE93", PrintAlignment::Center);
        $kkm->AddBarcode(BarcodeType::PDF417, "pdf417-payload", PrintAlignment::Center);
        $kkm->AddBarcode(BarcodeType::UPCA, "012345678905", PrintAlignment::Center);
        $kkm->AddBarcode(BarcodeType::UPCE, "01234565", PrintAlignment::Center);
        $kkm->AddBarcode(BarcodeType::ITF, "1234567890", PrintAlignment::Center);
        $kkm->AddBarcode(BarcodeType::CODABAR, "A123456A", PrintAlignment::Center);
        $kkm->AddBarcode(BarcodeType::CODE32, "01234567", PrintAlignment::Center);

        $kkm->Cash = 1;

        if ($kkm->PrintCheck())
        {

            echo "Идентификатор документа: {$kkm->DocId}\n";
            echo "Время операции: {$kkm->ServerTime->format('d.m.Y H:i:s')}\n";
            echo "Адрес сайта уполномоченного органа(ФНС) в сети «Интернет»: {$kkm->FnFnsUrl}\n";
            echo "Серийный номер фискального накопителя: {$kkm->FnSerialNumber}\n";
            echo "Регистрационный номер ККТ: {$kkm->RnNumber}\n";
            echo "Номер смены: {$kkm->ShiftNumber}\n";
            echo "Номер чека: {$kkm->CheckNumber}\n";
            echo "Дата и время документа по часам ФН: {$kkm->FiscalDatetime->format('d.m.Y H:i:s')}\n";
            echo "ФП чека: {$kkm->FiscalSign}\n";


        }
        else
            echo "Код ошибки: {$kkm->ErrorCode} {$kkm->ErrorDescription}\n";

        return $kkm;
    },
];
