<?php

declare(strict_types=1);

/**
 * Name: Peggy Frimpong
 * Student ID: 22487319
 * Question: Q3 - Polymorphism
 */

interface PaymentMethod
{
    public function getName(): string;

    public function calculateFee(float $amount): float;

    public function pay(float $amount): string;
}

final class MobileMoneyPayment implements PaymentMethod
{
    public function __construct(
        private readonly string $network,
        private readonly string $phoneNumber,
    ) {}

    public function getName(): string
    {
        return "Mobile Money ({$this->network})";
    }

    public function calculateFee(float $amount): float
    {
        return round($amount * 0.015, 2);
    }

    public function pay(float $amount): string
    {
        $fee = $this->calculateFee($amount);
        $total = round($amount + $fee, 2);
        return sprintf(
            'Paid GHS %.2f (fee: GHS %.2f, total: GHS %.2f) via %s [%s]',
            $amount,
            $fee,
            $total,
            $this->getName(),
            $this->phoneNumber
        );
    }
}

final class CardPayment implements PaymentMethod
{
    public function __construct(
        private readonly string $last4,
    ) {}

    public function getName(): string
    {
        return 'Card';
    }

    public function calculateFee(float $amount): float
    {
        return round($amount * 0.025 + 1.0, 2);
    }

    public function pay(float $amount): string
    {
        $fee = $this->calculateFee($amount);
        $total = round($amount + $fee, 2);
        return sprintf(
            'Paid GHS %.2f (fee: GHS %.2f, total: GHS %.2f) via %s ending in %s',
            $amount,
            $fee,
            $total,
            $this->getName(),
            $this->last4
        );
    }
}

final class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function calculateFee(float $amount): float
    {
        return 0.0;
    }

    public function pay(float $amount): string
    {
        return sprintf('Paid GHS %.2f (fee: GHS 0.00, total: GHS %.2f) via %s', $amount, $amount, $this->getName());
    }
}

function checkout(PaymentMethod $method, float $amount): void
{
    if ($amount <= 0.0) {
        throw new InvalidArgumentException('Payment amount must be greater than zero.');
    }

    echo $method->pay($amount) . "\n";
}

$methods = [
    new MobileMoneyPayment('MTN', '0244000000'),
    new CardPayment('4821'),
    new CashPayment(),
];

foreach ($methods as $method) {
    checkout($method, 250.0);
}