<?php

class Product
{
    protected string $name;
    protected float $price;
    private string $sku;

    public final function getSku()
    {
        return $this->sku;
    }

    public final function getPrice()
    {
        return $this->price;
    }

    public final function getSummary()
    {
        return sprintf('%s, %s, %.2f', $this->name, $this->sku, $this->price);
    }

    public function apllyDiscount(float $percent) {
        if ($percent > 0) {
            $this->price -= ($this->price * $percent / 100);
        }
        return 'product';
        
    
    } 
}
