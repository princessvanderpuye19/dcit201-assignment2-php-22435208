<?php
/*
 * Name:VANDERPUYE PRINCESS
 * Student ID:22435208
 * Question: 2 (Inheritance)
 */

declare(strict_types=1);

class Product
{
    protected string $name;
    protected float $price;
    private string $sku;

    public function __construct(string $name, float $price, string $sku)
    {
    }
   
    final public  function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('%s, %s, %.2f', $this->name, $this->sku, $this->price);
    }

    public function applyDiscount(float $percent) {
        if ($percent > 0 && $percent <= 100 ) {
            $this->price -= ($this->price * $percent / 100);
        }
         
    } 
}