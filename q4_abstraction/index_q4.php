<?php
// Name: Xixeshi-Adonu Daniel | Student ID: 22477325 | Question 4
declare(strict_types=1);
require_once 'ReportExporters.php';

// 1. Creating rows of student scores
$scores = [
    ['ID' => '13301', 'Name' => 'Ramzy Man', 'Score' => 88],
    ['ID' => '13302', 'Name' => 'Kwame Owusu', 'Score' => 92],
    ['ID' => '13303', 'Name' => 'Cynthia Ofori', 'Score' => 79],
];

$title = 'CSCD 301 Lab Scores';
$date = '2026-12-27';

$csvExporter = new CsvExporter($title, $date);
$mdExporter = new MarkdownExporter($title, $date);

// 2. Exporting with both exporters and print the results
echo "=== CSV EXPORT ===" . "\n";
echo $csvExporter->export($scores) . "\n" . "\n";

echo "=== MARKDOWN EXPORT ===" . "\n";
echo $mdExporter->export($scores) . "\n" ."\n";

// 3. Saving both files into the output folder
$csvPath = saveReport($csvExporter, $scores, 'lab_scores');
$mdPath = saveReport($mdExporter, $scores, 'lab_scores');

echo "Saved CSV to: {$csvPath}" . "\n";
echo "Saved Markdown to: {$mdPath}" . "\n" . "\n";

// 4. Use try/catch to show ReportExporter cannot be instantiated
try {
    $exporter = new ReportExporter($title, $date);
} catch (Error $e) {
    echo "Cannot instantiate abstract class: " . $e->getMessage() ."\n";
}
