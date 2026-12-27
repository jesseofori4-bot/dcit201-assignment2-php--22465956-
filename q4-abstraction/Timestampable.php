<?php
declare(strict_types=1);

// Name: Jesse Kwame Atta Owiredu | ID: 22465956 | Question: Q4 (Abstraction)

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}