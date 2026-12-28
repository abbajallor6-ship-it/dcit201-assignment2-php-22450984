<?php
// Name: Atiku Kausar Osman
// Student ID: 22450984
// Question 4: CSV Exporter

declare(strict_types=1);

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            function ($value): string {
                $value = (string) $value;

                return '"' . str_replace('"', '""', $value) . '"';
            },
            $row
        );

        return implode(",", $values);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}