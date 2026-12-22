<?php
declare(strict_types=1);

// Name: Joseph Nuakoh
// Student ID: 22490011
// Question 3: Polymorphism

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash Payment";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}