<?php
// Name: Atiku Kausar Osman
// Student ID: 22450984
// Question 3: Card Payment

declare(strict_types=1);

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
    }

    public function getName(): string
    {
        return "Card ending in "
            . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}