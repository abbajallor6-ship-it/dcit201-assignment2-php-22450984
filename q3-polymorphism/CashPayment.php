<?php
// Name: Atiku Kausar Osman
// Student ID: 22450984
// Question 3: Cash Payment

declare(strict_types=1);

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}