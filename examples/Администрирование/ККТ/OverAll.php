<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Администрирование|ККТ',
    'title' => 'Общие счётчики',
    'sort' => 13,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->getOverAll();

        if ($kkm->ok) {
            $yesNo = static fn (bool $value): string => $value ? 'да' : 'нет';
            $block = function (string $title, string $prefix) use ($kkm): void {
                $v = static fn (string $name) => $kkm->{$prefix . $name};
                echo (
                    "\n--- {$title} ---\n" .
                    "Сумма: {$v('Sum')}\n" .
                    "Чеков: {$v('Count')}\n" .
                    "Оплаты:\n" .
                    "  Всего: {$v('PaymentsSum')}\n" .
                    "  Наличными: {$v('PaymentsCash')}\n" .
                    "  Безналичными: {$v('PaymentsElectronically')}\n" .
                    "  Аванс: {$v('PaymentsPrepaid')}\n" .
                    "  Кредит: {$v('PaymentsCredit')}\n" .
                    "  Встречное: {$v('PaymentsBarter')}\n" .
                    "Скидки: {$v('DiscountSum')} (кол-во: {$v('DiscountCount')})\n" .
                    "Надбавки: {$v('AddingSum')} (кол-во: {$v('AddingCount')})\n" .
                    "НДС:\n" .
                    "  0%: {$v('TaxVat0')}\n" .
                    "  без НДС: {$v('TaxVatNo')}\n" .
                    "  5%: {$v('TaxVat5')}\n" .
                    "  5/105: {$v('TaxVat105')}\n" .
                    "  7%: {$v('TaxVat7')}\n" .
                    "  7/107: {$v('TaxVat107')}\n" .
                    "  10%: {$v('TaxVat10')}\n" .
                    "  10/110: {$v('TaxVat110')}\n" .
                    "  20%: {$v('TaxVat20')}\n" .
                    "  20/120: {$v('TaxVat120')}\n" .
                    "  22%: {$v('TaxVat22')}\n" .
                    "  22/122: {$v('TaxVat122')}\n");
            };

            echo (
                "Необнуляемые итоги получены.\n" .
                "Данные загружены из ФН: {$yesNo($kkm->overallIsDataLoaded)}\n" .
                "Общая сумма: {$kkm->overallSum}\n" .
                "Документов: {$kkm->overallCount}\n" .
                "Наличные в ящике: {$kkm->overallCashDrawerSum}\n" .
                "Операций: {$kkm->overallCashDrawerCount}\n" .
                "Коррекции: {$kkm->overallCorrectionSum}\n" .
                "Количество коррекций: {$kkm->overallCorrectionsNumber}\n" .
                "Необнуляемая сумма продаж: {$kkm->nonZeroSum}");

            $block('Приход', 'overallSales');
            $block('Возврат прихода', 'overallSalesReturn');
            $block('Коррекция прихода', 'overallSalesCorrection');
            $block('Коррекция возврата прихода', 'overallSalesReturnCorrection');
            $block('Расход', 'overallPurchases');
            $block('Возврат расхода', 'overallPurchasesReturn');
            $block('Коррекция расхода', 'overallPurchasesCorrection');
            $block('Коррекция возврата расхода', 'overallPurchasesReturnCorrection');
        } else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
