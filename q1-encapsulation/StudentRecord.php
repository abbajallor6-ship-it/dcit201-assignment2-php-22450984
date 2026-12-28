<?php
// Name: Atiku Kausar Osman
// Student ID: 22450984
// Question 1: Encapsulation Testing

declare(strict_types=1);

require_once 'StudentRecord.php';

echo "===== QUESTION 1: ENCAPSULATION =====\n\n";

$student = new StudentRecord("22450984", "Atiku Kausar Osman");

echo "Student Name: " . $student->getName() . "\n";
echo "Student ID: " . $student->studentId . "\n\n";

echo "Adding Valid Scores:\n";

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("MATH 223", 78.0));
var_dump($student->addScore("STAT 221", 90.0));

echo "\nTesting Score Above 100:\n";
var_dump($student->addScore("DCIT 202", 120.0));

echo "\nTesting Duplicate Course:\n";
var_dump($student->addScore("DCIT 201", 75.0));

echo "\nTesting Invalid Course Code:\n";
var_dump($student->addScore("dcit201", 80.0));

echo "\nCourse Count: " . $student->getCourseCount() . "\n";

echo "Average: " . $student->getAverage() . "\n";

echo "\nIndividual Grades:\n";

echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "MATH 223: " . $student->getGrade("MATH 223") . "\n";
echo "STAT 221: " . $student->getGrade("STAT 221") . "\n";
echo "DCIT 205: " . $student->getGrade("DCIT 205") . "\n";

echo "\nTesting Empty Name:\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

echo "\nTesting Private Scores:\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Access denied: " . $e->getMessage() . "\n";
}

echo "\nTesting Readonly Student ID:\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Modification denied: " . $e->getMessage() . "\n";
}