<?php
declare(strict_types=1);

// Name: Nana Kwabena Tenkorang Abrah Danquah
// Student ID: 22452613
// Question 3: Polymorphism in PHP

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
