<?php

namespace Tests\Integration;

use App\Services\InstallmentCalculator;
use App\Services\InvoiceQuotationService;
use App\Services\TuitionCalculator;
use PHPUnit\Framework\TestCase;

class InvoiceQuotationServiceTest extends TestCase
{
    public function test_tuition_credit_balance_and_installments_are_integrated(): void
    {
        $service = new InvoiceQuotationService(new TuitionCalculator, new InstallmentCalculator);

        $quote = $service->quote(4, 100_000, 2);

        $this->assertSame(1_800_000, $quote['base']);
        $this->assertSame(1_700_000, $quote['total']);
        $this->assertSame([850_000, 850_000], $quote['installments']);
        $this->assertSame($quote['total'], array_sum($quote['installments']));
    }
}
