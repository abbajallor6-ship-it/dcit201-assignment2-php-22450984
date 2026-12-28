<?php
// Name: Atiku Kausar Osman
// Student ID: 22450984
// Question 4: Abstraction Testing

declare(strict_types=1);

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

echo "===== QUESTION 4: ABSTRACTION =====\n\n";

$rows = [
    [
        "Student" => "Atiku Kausar Osman",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Student" => "Abdul",
        "Course" => "STAT 221",
        "Score" => 78
    ],
    [
        "Student" => "Amina",
        "Course" => "MATH 223",
        "Score" => 92
    ]
];

$date = date('Y-m-d');

$csv = new CsvExporter(
    "Student Academic Report",
    $date
);

$markdown = new MarkdownExporter(
    "Student Academic Report",
    $date
);

echo "CSV REPORT:\n\n";

echo $csv->export($rows);

echo "\n\nMARKDOWN REPORT:\n\n";

echo $markdown->export($rows);

echo "\n\nSAVING REPORTS:\n";

$csvPath = saveReport(
    $csv,
    $rows,
    "student-report"
);

$mdPath = saveReport(
    $markdown,
    $rows,
    "student-report"
);

echo "CSV saved to: " . $csvPath . "\n";

echo "Markdown saved to: " . $mdPath . "\n";

echo "\nTesting Abstract Class:\n";

try {
    $report = new ReportExporter(
        "Test Report",
        $date
    );

} catch (Error $e) {
    echo "Cannot instantiate abstract class: "
        . $e->getMessage() . "\n";
}