<?php
declare(strict_types=1);

// Name: Joseph Nuakoh
// Student ID: 22490011
// Question 2: Inheritance

class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);

        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException(
                "Warranty months cannot be negative."
            );
        }

        $this->warrantyMonths = $warrantyMonths;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Warranty: " . $this->warrantyMonths . " months";
    }
}
