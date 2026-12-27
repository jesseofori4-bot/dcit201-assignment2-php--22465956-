<?php
declare(strict_types=1);

// Name: Jesse Kwame Atta Owiredu | ID: 22465956 | Question: Q2 (Inheritance)

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        $todayDate = DateTimeImmutable::createFromFormat('Y-m-d', $today);
        $expiry = DateTimeImmutable::createFromFormat('Y-m-d', $this->expiryDate);

        if ($todayDate === false || $expiry === false) {
            throw new InvalidArgumentException('Dates must be in Y-m-d format.');
        }

        return $todayDate > $expiry;
    }

    public function getFoodSummary(): string
    {
        return $this->getSummary() . " | Expires: {$this->expiryDate}";
    }
}