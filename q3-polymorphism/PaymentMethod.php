<?php
/*
 * Name:VANDERPUYE PRINCESS
 * Student ID:22435208
 * Question: 3 (Polymorphism)
 */

declare(strict_types=1);

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException('Mobile money number must be 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
        return "Mobile Money ({$this->network->value} - {$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}