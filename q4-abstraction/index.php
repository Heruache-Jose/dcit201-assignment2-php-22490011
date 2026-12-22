<?php
declare(strict_types=1);

// Name: Joseph Nuakoh
// Student ID: 22490011
// Question 4: Abstraction

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

// Function to save exported reports
function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filePath = $outputDirectory . '/'
        . $basename . '.'
        . $exporter->getFileExtension();

    file_put_contents($filePath, $exporter->export($rows));

    return 'output/' . $basename . '.'
        . $exporter->getFileExtension();
}

// Sample report data
$rows = [
    [
        'Student ID' => '22490011',
        'Name' => 'Joseph Nuakoh',
        'Score' => 85
    ],
    [
        'Student ID' => '22490012',
        'Name' => 'Reagan Nuakoh',
        'Score' => 78
    ],
    [
        'Student ID' => '22490013',
        'Name' => 'Bismark Nuakoh',
        'Score' => 92
    ]
];

$title = "Student Performance Report";
$date = "2026-12-22";

// Creating exporters
$csvExporter = new CsvExporter($title, $date);
$markdownExporter = new MarkdownExporter($title, $date);

echo "CSV REPORT\n\n";
echo $csvExporter->export($rows);

echo "\n\nMARKDOWN REPORT\n\n";
echo $markdownExporter->export($rows);

// Saving report files
echo "\n\nSAVING REPORTS\n";

$csvPath = saveReport(
    $csvExporter,
    $rows,
    'student-report'
);

$markdownPath = saveReport(
    $markdownExporter,
    $rows,
    'student-report'
);

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n";

// Testing abstract class
echo "\nABSTRACT CLASS TEST\n";

try {
    $report = new ReportExporter($title, $date);
} catch (Error $e) {
    echo "ReportExporter cannot be instantiated directly.\n";
}