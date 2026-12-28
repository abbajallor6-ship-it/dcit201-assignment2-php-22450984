<?php
// Name: Atiku Kausar Osman
// Student ID: 22450984
// Question 4: Abstract ReportExporter

declare(strict_types=1);

require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "\nTotal records: " . $count
            . "\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if (empty($rows)) {
            return $this->formatHeader([])
                . $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);

        $output = $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}