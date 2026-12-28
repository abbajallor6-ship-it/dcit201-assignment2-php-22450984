<?php
// Name: Atiku Kausar Osman
// Student ID: 22450984
// Question 3: Payment Interface

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}