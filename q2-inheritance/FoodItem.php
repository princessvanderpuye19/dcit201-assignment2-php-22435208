<?php
/*
 * Name:VANDERPUYE PRINCESS
 * Student ID:22435208
 * Question: 1 (Encapsulation)
 */

declare(strict_types=1);

class foodItem extends product
{
    public string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return strtotime($this->expiryDate) < strtotime($today);
    }

    public function getFoodSummary(): string
    {
        return parent::getSummary() . " | Expires: {$this->expiryDate}";
    }
}
