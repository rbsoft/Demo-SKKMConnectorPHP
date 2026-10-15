<?php

declare(strict_types=1);

use Skkm\Connector\ServerKkm;

return [
    'group' => 'Администрирование|ККТ',
    'title' => 'Итоги смены',
    'sort' => 9,
    'run' => function (ServerKkm $kkm, string $deviceName, string $cashierName, string $cashierVatin, string $documentId, string $fromDate, string $toDate): ServerKkm {
        $kkm->deviceName = $deviceName;
        $kkm->getTotals();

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
                "Итоги смены получены.\n" .
                "Номер смены: {$kkm->shiftTotalShiftNumber}\n" .
                "Счётчики прочитаны из ФН: {$yesNo($kkm->shiftTotalIsCountersReaded)}\n" .
                "Остаток в ящике: {$kkm->shiftTotalCashDrawerSum}\n" .
                "Операций: {$kkm->shiftTotalCashDrawerCount}\n" .
                "Внесения: {$kkm->shiftTotalIncomeSum} (кол-во: {$kkm->shiftTotalIncomeCount})\n" .
                "Выемки: {$kkm->shiftTotalOutcomeSum} (кол-во: {$kkm->shiftTotalOutcomeCount})\n" .
                "Коррекции: {$kkm->shiftTotalCorrectionSum}\n" .
                "Количество коррекций: {$kkm->shiftTotalCorrectionsNumber}");

            $block('Приход', 'shiftTotalSales');
            $block('Возврат прихода', 'shiftTotalSalesReturn');
            $block('Коррекция прихода', 'shiftTotalSalesCorrection');
            $block('Коррекция возврата прихода', 'shiftTotalSalesReturnCorrection');
            $block('Расход', 'shiftTotalPurchases');
            $block('Возврат расхода', 'shiftTotalPurchasesReturn');
            $block('Коррекция расхода', 'shiftTotalPurchasesCorrection');
            $block('Коррекция возврата расхода', 'shiftTotalPurchasesReturnCorrection');
        } else
            echo ("Ошибка [{$kkm->errorCode}]: {$kkm->errorDescription}");

        return $kkm;
    },
];
