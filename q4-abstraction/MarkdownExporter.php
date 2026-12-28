<?php
// Name: Atiku Kausar Osman
// Student ID: 22450984
// Question 4: Markdown Exporter

declare(strict_types=1);

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";

        $header .= "| " . implode(" | ", $columns) . " |\n";

        $header .= "| "
            . implode(" | ", array_fill(0, count($columns), "---"))
            . " |";

        return $header;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => (string) $value,
            $row
        );

        return "| " . implode(" | ", $values) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}