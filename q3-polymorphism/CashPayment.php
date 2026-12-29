<?php
/*
 * Name:VANDERPUYE PRINCESS
 * Student ID:22435208
 * Question: 3 (Polymorphism)
 */

declare(strict_types=1);

class CashPayment implements PaymentMethod {

    public function getName(): string {

        return 'Cash';
    }

    public function getFee(float $amount): float {

        return 0.0;
    }
    
}
