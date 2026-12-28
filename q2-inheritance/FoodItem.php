<?php
// Name: Atiku Kausar Osman
// Student ID: 22450984
// Question 2: Inheritance - FoodItem

declare(strict_types=1);

require_once 'Product.php';

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);

        if (
            $date === false ||
            $date->format('Y-m-d') !== $expiryDate
        ) {
            throw new InvalidArgumentException(
                "Expiry date must be in Y-m-d format."
            );
        }

        parent::__construct($name, $price, $sku);

        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Expiry Date: " . $this->expiryDate;
    }
}