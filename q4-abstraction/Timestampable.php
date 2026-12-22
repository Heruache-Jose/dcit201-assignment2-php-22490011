<?php
declare(strict_types=1);

// Name: Joseph Nuakoh
// Student ID: 22490011
// Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}