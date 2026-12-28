<?php
declare(strict_types=1);

// Name: Nana Kwabena Tenkorang Abrah Danquah
// Student ID: 22452613
// Question 4: Abstraction in PHP

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $content = $e->export($rows);
    $relativePath = "output/{$basename}." . $e->getFileExtension();
    file_put_contents(__DIR__ . '/' . $relativePath, $content);

    return $relativePath;
}

echo "=== Q4: Report Exporters Test ===\n\n";

$scores = [
    ["StudentID" => "10987654", "Name" => "Ama Boateng", "Course" => "DCIT 201", "Score" => 85.5],
    ["StudentID" => "10987655", "Name" => "Kofi Mensah", "Course" => "DCIT 201", "Score" => 74.0],
    ["StudentID" => "10987656", "Name" => "Esi Owusu",   "Course" => "DCIT 201", "Score" => 91.0],
];

$csvExporter = new CsvExporter("DCIT 201 Lab Scores", "2026-12-24");
$mdExporter  = new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-24");

echo "--- CSV Output ---\n";
echo $csvExporter->export($scores) . "\n\n";

echo "--- Markdown Output ---\n";
echo $mdExporter->export($scores) . "\n\n";

$csvPath = saveReport($csvExporter, $scores, "lab_scores");
$mdPath  = saveReport($mdExporter, $scores, "lab_scores");

echo "Saved CSV report to: {$csvPath}\n";
echo "Saved Markdown report to: {$mdPath}\n\n";

// Verify ReportExporter cannot be instantiated directly
try {
    $abstractTest = new ReportExporter("Test", "2026-12-24");
} catch (Error $e) {
    echo "[PASS] Abstract class instantiation blocked: " . $e->getMessage() . "\n";
}
