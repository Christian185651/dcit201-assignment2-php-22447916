<?php
declare(strict_types=1);
// Name: GBLI CHRISTIAN TETTEH
// Student ID: 22447916
// Question 4

require_once "interfaces/Exportable.php";
require_once "traits/Timestampable.php";

require_once "classes/ReportExporter.php";
require_once "classes/CsvExporter.php";
require_once "classes/MarkdownExporter.php";

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    $folder = __DIR__ . "/output";

    if (!is_dir($folder)) {
        if (!mkdir($folder, 0777, true) && !is_dir($folder)) {
            throw new RuntimeException("Cannot create output folder");
        }
    }

    $extension = $e->getFileExtension();

    $filepath = $folder . "/" . $basename . "." . $extension;

    $content = $e->export($rows);

    if (file_put_contents($filepath, $content) === false) {
        throw new RuntimeException("Cannot save report");
    }

    return "output/" . $basename . "." . $extension;
}

// Student scores
$students = [
    ["Name" => "Ama", "Score" => 85],
    ["Name" => "Kofi", "Score" => 72],
    ["Name" => "Abena", "Score" => 90]
];

$title = "Student Lab Scores";
$date = date("Y-m-d");

// Create exporters
$csv = new CsvExporter($title, $date);

$markdown = new MarkdownExporter($title, $date);

// Test CSV
echo "CSV REPORT\n";
echo $csv->export($students);

echo "\n\n";

// Test Markdown
echo "MARKDOWN REPORT\n";
echo $markdown->export($students);

echo "\n\n";

// Save reports
echo "Saved: " . saveReport($csv, $students, "scores") . "\n";

echo "Saved: " . saveReport($markdown, $students, "scores") . "\n";

// Test abstract class instantiation
echo "\nTesting Abstract Class:\n";

try {
    $reflection = new ReflectionClass(ReportExporter::class);

    $reflection->newInstance($title, $date);

} catch (ReflectionException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}