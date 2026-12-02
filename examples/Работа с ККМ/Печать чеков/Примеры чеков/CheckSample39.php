<?php

use RBSoftSkkm\Enums\CheckTimeZone;
use RBSoftSkkm\Enums\CheckType;
use RBSoftSkkm\Enums\MeasureOfQuantity;
use RBSoftSkkm\Enums\SignCalculationObject;
use RBSoftSkkm\Enums\SignMethodCalculation;
use RBSoftSkkm\Enums\TaxRate;
use RBSoftSkkm\Enums\TaxSystem;
use RBSoftSkkm\SkkmConnector;

return [
    'group' => 'Работа с ККМ|Печать чеков|Примеры чеков',
    'title' => 'Онлайн оплата',
    'sort' => 30,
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
        // ИНН кассира (необязательно):
        $kkm->CashierVatin = $cashierVatin;
        // NewCheck — очищает предыдущий чек и задаёт тип операции, систему налогообложения
        // CheckType.Sale задаёт чеку тип операции «приход».
        // TaxSystem.Osn задаёт чеку систему налогообложения ОСН (общая).
        $kkm->NewCheck(CheckType::Sale, TaxSystem::Osn);

        // Шапка и подвал чека
        $kkm->TextBefore = "Текст до товаров";
        $kkm->TextAfter = "Текст после товаров";

        // Добавляем позицию в чек
        $kkm->AddPosition(
            "Услуга",
            1,
            250,
            250,
            TaxRate::Vat20, // ставка НДС 20%
            SignCalculationObject::Service, // услуга
            SignMethodCalculation::FullPayment, // полный расчёт
            MeasureOfQuantity::Piece); // штуки

        // Электронный чек и расчёт в сети Интернет
        $kkm->IsElectronically = true;
        $kkm->IsOperationOnline = true;

        // Данные о продаже
        $kkm->SenderEmail = "ivanov@mail.ru";
        $kkm->SaleAddress = "г. Москва, ул. Ленина, д. 1";
        $kkm->SaleLocation = "https://shop.ru";

        // Часовой пояс (2 — МСК)
        $kkm->TimeZone = CheckTimeZone::Msk;

        // Доп. реквизит чека
        $kkm->AdditionalAttribute = "6702704322";

        // Данные покупателя
        $kkm->CustomerInfo = "Иванов И. И.";
        $kkm->CustomerVatin = "500100732259";
        $kkm->CustomerEmail = "ivanov@mail.ru";
        $kkm->CustomerPhone = "+79001234567";
        $kkm->CustomerDateOfBirth = "01.01.1990";
        $kkm->CustomerCitizenship = "643";
        $kkm->CustomerDocumentTypeCode = "21";
        $kkm->CustomerDocumentData = "4509 123456";
        $kkm->CustomerAddress = "г. Москва, ул. Ленина, д. 1";

        // Дополнительный реквизит пользователя (тег 1086)
        $kkm->UserAttributeName = "НомерЗаказа";
        $kkm->UserAttributeValue = "42";

        // Операционный реквизит чека (тег 1270)
        $kkm->OperationalAttributeDateTime = "03.07.2026";
        $kkm->OperationalAttributeOperationID = 1;
        $kkm->OperationalAttributeOperationData = "Оплата по договору";

        // Отраслевой реквизит чека (теги 1262–1265)
        $kkm->IndustryAttributeIdentifierFoiv = "030";
        $kkm->IndustryAttributeDocumentDate = "21.11.2023";
        $kkm->IndustryAttributeDocumentNumber = "1944";
        $kkm->IndustryAttributeAttributeValue = "UUID=8f3a9d1c-7e2b-4a5f-9c8d-1e2f3a4b5c6d&Time=1746530733410";

        $kkm->Cash = 250; // сумма наличными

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
