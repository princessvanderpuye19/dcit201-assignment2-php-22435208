<?php
/*
 * Name:VANDERPUYE PRINCESS
 * Student ID:22435208
 * Question: 1 (Encapsulation)
 */

declare(strict_types=1);

class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths)
    {
        parent::__construct($name, $price, $sku);
        $this->warrantyMonths = $warrantyMonths;
    }

    public function getWarranty(): string
    {
        return parent::getSummary() . " | Warranty: {$this->warrantyMonths} months";
    }

}