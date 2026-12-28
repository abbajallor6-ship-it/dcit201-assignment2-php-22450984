<?php
// Name: Atiku Kausar Osman
// Student ID: 22450984
// Question 4: Timestampable Trait

declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}