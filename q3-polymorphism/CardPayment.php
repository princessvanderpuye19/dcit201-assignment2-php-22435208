<?php
/*
 * Name:VANDERPUYE PRINCESS
 * Student ID:22435208
 * Question: 3 (Polymorphism)
 */

declare(strict_types=1);

class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string
    {
        $lastfourdigits = substr(preg_replace('/\D/', '', $this->cardNumber), -4);
        return "Card (****{$lastfourdigits})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
    
}