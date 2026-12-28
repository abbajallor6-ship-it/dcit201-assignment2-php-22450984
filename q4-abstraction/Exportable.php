<?php
// Name: Atiku Kausar Osman
// Student ID: 22450984
// Question 4: Exportable Interface

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}