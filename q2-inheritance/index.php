<?php

declare(strict_types=1);

/**
 * Name: Peggy Frimpong
 * Student ID: 22487319
 * Question: Q2 - Inheritance
 */

class Product
{
    private string $sku;
    protected string $name;
    protected float $price;

    public function __construct(string $sku, string $name, float $price)
    {
        $sku = trim($sku);
        $name = trim($name);

        if ($sku === '') {
            throw new InvalidArgumentException('SKU cannot be empty.');
        }
        if ($name === '') {
            throw new InvalidArgumentException('Product name cannot be empty.');
        }
        if ($price < 0.0) {
            throw new InvalidArgumentException('Price cannot be negative.');
        }

        $this->sku = $sku;
        $this->name = $name;
        $this->price = $price;
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('[%s] %s - GHS %.2f', $this->sku, $this->name, $this->price);
    }
}

final class SmartPhone extends Product
{
    public function __construct(
        string $sku,
        string $name,
        float $price,
        private readonly string $brand,
        private readonly int $storageGb,
    ) {
        parent::__construct($sku, $name, $price);
    }

    public function getSummary(): string
    {
        // Demonstrates protected property access ($this->name) vs private $sku via getSku()
        return sprintf(
            '%s (%s, %dGB) - GHS %.2f [SKU: %s]',
            $this->name,
            $this->brand,
            $this->storageGb,
            $this->price,
            $this->getSku()
        );
    }
}

final class FoodItem extends Product
{
    public function __construct(
        string $sku,
        string $name,
        float $price,
        private readonly string $expiryDate,
    ) {
        parent::__construct($sku, $name, $price);
    }

    public function getSummary(): string
    {
        return sprintf(
            '%s (Expires: %s) - GHS %.2f [SKU: %s]',
            $this->name,
            $this->expiryDate,
            $this->price,
            $this->getSku()
        );
    }
}

$phone = new SmartPhone('SKU-1001', 'Pixel 9', 6400.0, 'Google', 256);
$food = new FoodItem('SKU-2001', 'Jasmine Rice 5kg', 145.0, '2026-12-31');

echo $phone->getSummary() . "\n";
echo $food->getSummary() . "\n";

// Optional check: uncomment the class below to capture PHP's fatal error for final method override:
// class InvalidFoodItem extends Product {
//     public function getSku(): string { return 'OVERRIDE'; }
// }