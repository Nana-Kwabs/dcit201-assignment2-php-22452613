<?php
declare(strict_types=1);

// Name: Nana Kwabena Tenkorang Abrah Danquah
// Student ID: 22452613
// Question 1: Encapsulation in PHP

require_once 'StudentRecord.php';

echo "=== Q1: Student Academic Record Test ===\n\n";

// Testing invalid student ID in constructor
try {
    $badStudent = new StudentRecord("1234", "Kwame Mensah");
} catch (InvalidArgumentException $e) {
    echo "[PASS] Invalid ID rejected: " . $e->getMessage() . "\n";
}

// Testing valid student record creation
$student = new StudentRecord("10987654", "  Ama Boateng  ");
echo "Created Record -> ID: {$student->studentId}, Name: {$student->getName()}\n";
echo "Initial Average: " . $student->getAverage() . "\n\n";

// Testing valid score additions
echo "Adding DCIT 201 (85.5): " . ($student->addScore("DCIT 201", 85.5) ? "Added" : "Rejected") . "\n";
echo "Adding DCIT 203 (76.0): " . ($student->addScore("DCIT 203", 76.0) ? "Added" : "Rejected") . "\n";
echo "Adding MATH 223 (62.0): " . ($student->addScore("MATH 223", 62.0) ? "Added" : "Rejected") . "\n\n";

// Testing invalid score additions
echo "Adding DCIT 205 (105.0 - >100): " . ($student->addScore("DCIT 205", 105.0) ? "Added" : "Rejected") . "\n";
echo "Adding DCIT 201 (90.0 - duplicate): " . ($student->addScore("DCIT 201", 90.0) ? "Added" : "Rejected") . "\n";
echo "Adding dcit 207 (70.0 - bad format): " . ($student->addScore("dcit 207", 70.0) ? "Added" : "Rejected") . "\n\n";

// Testing course count, average, and grades
echo "Course Count: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";
echo "Grade for DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "Grade for DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "Grade for MATH 223: " . $student->getGrade("MATH 223") . "\n";
echo "Grade for STAT 201 (not added): " . $student->getGrade("STAT 201") . "\n\n";

// Testing empty name rejection with try/catch
try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "[PASS] Empty name rejected: " . $e->getMessage() . "\n";
}

// Testing accessing private $scores from outside
try {
    $student->scores["DCIT 201"] = 100;
} catch (Error $e) {
    echo "[PASS] Private property access blocked: " . $e->getMessage() . "\n";
}

// Testing modifying public readonly $studentId from outside
try {
    $student->studentId = "99999999";
} catch (Error $e) {
    echo "[PASS] Readonly property modification blocked: " . $e->getMessage() . "\n";
}
