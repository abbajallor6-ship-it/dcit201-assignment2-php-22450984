<?php
// Name: Atiku Kausar Osman
// Student ID: 22450984
// Question 4: Save Report Function

declare(strict_types=1);

require_once 'Exportable.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $outputFolder = __DIR__ . '/output';

    if (!is_dir($outputFolder)) {
        mkdir($outputFolder, 0777, true);
    }

    $filePath = $outputFolder . '/'
        . $basename . '.' . $e->getFileExtension();

    $result = file_put_contents(
        $filePath,
        $e->export($rows)
    );

    if ($result === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $filePath;
}