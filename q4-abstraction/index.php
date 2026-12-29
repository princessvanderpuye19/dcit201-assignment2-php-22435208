<?php
/*
 * Name:VANDERPUYE PRINCESS
 * Student ID:22435208
 * Question: 4 (abstraction)
 */

declare(strict_types=1);

require_once 'ReportExporter.php';
require_once 'Timestampable.php';

$scores = [
    ['Student ID' => '22435290', 'Name' => 'Ama Mens', 'Score' => 88],
    ['Student ID' => '22435267', 'Name' => 'Kwame Appiah', 'Score' => 76],
    ['Student ID' => '22433210', 'Name' => 'Fred Asante', 'Score' => 91],
];

$csvExporter = new CsvExporter('DCIT 203 Lab Scores', '2026-12-25');
$mdExporter = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-20');

echo "--- CSV OUTPUT ---\n";
echo $csvExporter->export($scores) . "\n\n";

echo "--- MARKDOWN OUTPUT ---\n";
echo $mdExporter->export($scores) . "\n\n";

$csvPath = saveReport($csvExporter, $scores, 'lab_scores');
$mdPath = saveReport($mdExporter, $scores, 'lab_scores');

echo "Saved CSV to: {$csvPath}\n";
echo "Saved Markdown to: {$mdPath}\n\n";

try {
    $exporter = new CsvExporter('Test', '2026-12-28');
} catch (Throwable $e) {
    echo "Instantiation error: {$e->getMessage()}\n";

}