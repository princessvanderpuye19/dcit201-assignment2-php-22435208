<?php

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