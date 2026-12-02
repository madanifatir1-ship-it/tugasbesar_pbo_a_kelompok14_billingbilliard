<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Calculators\HourlyBillingCalculator;
use App\Calculators\PackageBillingCalculator;
use App\Contracts\BillingCalculatorInterface;
use App\Domain\Tarif\TarifMejaRegular;
use PHPUnit\Framework\TestCase;

final class BillingCalculatorInterfaceTest extends TestCase
{
    public function test_hourly_billing_calculator_mengimplementasikan_interface_dengan_benar(): void
    {
        $calculator = new HourlyBillingCalculator();
        $this->assertInstanceOf(BillingCalculatorInterface::class, $calculator);

        $strategi = new TarifMejaRegular();
        // 3 jam regular non-member = 135.000 + item 15.000 = 150.000 + pajak 10% (15.000) = 165.000
        $hasil = $calculator->hitungTagihan($strategi, 180, 15000, false);

        $this->assertSame(0, $hasil['diskon_paket']);
        $this->assertSame(150000, $hasil['subtotal']);
        $this->assertSame(15000, $hasil['pajak_hiburan']);
        $this->assertSame(165000, $hasil['grand_total']);
    }

    public function test_package_billing_calculator_memberikan_diskon_bundling_durasi(): void
    {
        $calculator = new PackageBillingCalculator();
        $this->assertInstanceOf(BillingCalculatorInterface::class, $calculator);

        $strategi = new TarifMejaRegular();
        // 3 jam regular non-member = 135.000; diskon paket 3 jam (18%) = 24.300 -> sewa = 110.700
        $hasil = $calculator->hitungTagihan($strategi, 180, 0, false);

        $this->assertSame(24300, $hasil['diskon_paket']);
        $this->assertSame(110700, $hasil['total_sewa_meja']);
        $this->assertSame(11070, $hasil['pajak_hiburan']);
        $this->assertSame(121770, $hasil['grand_total']);
    }
}
