<?php
declare(strict_types=1);

// Nana Kwame Oware Gyekye - 22492333 question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student' => 'Ama Mensah', 'DCIT 201' => 85, 'DCIT 202' => 90],
    ['Student' => 'Kojo Asare', 'DCIT 201' => 72, 'DCIT 202' => 78],
    ['Student' => 'Esi Boateng', 'DCIT 201' => 94, 'DCIT 202' => 88],
];

$date = date('Y-m-d');
$csvExporter = new CsvExporter('Lab Scores', $date);
$markdownExporter = new MarkdownExporter('Lab Scores', $date);

echo "CSV report:\n";
echo $csvExporter->export($rows) . PHP_EOL . PHP_EOL;

echo "Markdown report:\n";
echo $markdownExporter->export($rows) . PHP_EOL . PHP_EOL;

echo 'Saved: ' . saveReport($csvExporter, $rows, 'lab-scores') . PHP_EOL;
echo 'Saved: ' . saveReport($markdownExporter, $rows, 'lab-scores') . PHP_EOL;

try {
    new ReportExporter('Test', $date);
} catch (Error $e) {
    echo 'Cannot instantiate abstract exporter: ' . $e->getMessage() . PHP_EOL;
}