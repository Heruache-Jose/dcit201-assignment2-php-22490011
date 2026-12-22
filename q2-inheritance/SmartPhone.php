<?php
declare(strict_types=1);

// Name: Joseph Nuakoh
// Student ID: 22490011
// Question 2: Inheritance

class SmartPhone extends ElectronicItem
{
    private int $storageGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );

        if ($storageGB <= 0) {
            throw new InvalidArgumentException(
                "Storage size must be greater than zero."
            );
        }

        $this->storageGB = $storageGB;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Storage: " . $this->storageGB . "GB";
    }
}
