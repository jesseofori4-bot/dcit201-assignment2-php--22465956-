<?php
declare(strict_types=1);

// Name: Jesse Kwame Atta Owiredu | ID: 22465956 | Question: Q3 (Polymorphism)

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}