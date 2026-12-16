<?php declare(strict_types=1);

namespace App;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/FinancialCalculator.php';

#[CoversClass(FinancialCalculator::class)]
final class FinancialCalculatorTest extends TestCase
{
    public function testMonthlyPaymentIsRoundedToCentsWhenInterestIsCharged(): void
    {
        $calculator = new FinancialCalculator();

        self::assertSame(1266.71, $calculator->calculateMonthlyMortgagePayment(250000, 0.045, 30));
    }

    public function testInterestFreeMonthlyPaymentIsNotRoundedToCents(): void
    {
        $calculator = new FinancialCalculator();

        self::assertSame(83.33333333333333, $calculator->calculateMonthlyMortgagePayment(1000, 0, 1));
    }

    #[TestWith([0, 0.045, 30, 'Principal must be greater than zero.'])]
    #[TestWith([-1, 0.045, 30, 'Principal must be greater than zero.'])]
    #[TestWith([250000, -0.01, 30, 'Annual interest rate cannot be negative.'])]
    #[TestWith([250000, 0.045, 0, 'Loan term must be greater than zero.'])]
    #[TestWith([250000, 0.045, -1, 'Loan term must be greater than zero.'])]
    public function testRejectsInvalidLoanParameters(
        float $principal,
        float $annualInterestRate,
        int $loanTermYears,
        string $message
    ): void {
        $calculator = new FinancialCalculator();

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($message);

        $calculator->calculateMonthlyMortgagePayment($principal, $annualInterestRate, $loanTermYears);
    }
}
