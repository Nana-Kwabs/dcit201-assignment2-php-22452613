<?php
declare(strict_types=1);

// Name: Nana Kwabena Tenkorang Abrah Danquah
// Student ID: 22452613
// Question 2: Inheritance in PHP

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {}

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf("%s (%s) - GHS %.2f", $this->name, $this->sku, $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent > 0 && $percent <= 100) {
            $this->price -= $this->price * ($percent / 100);
        }
    }
}
