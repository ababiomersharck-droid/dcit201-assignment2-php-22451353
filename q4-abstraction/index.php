<?php
declare(strict_types=1);
// Mershack Ababio Eyiram | 22451353 | Q4
require __DIR__ . '/Exporters.php';

$rows = [
    ['Student' => 'Ama', 'Score' => 82],
    ['Student' => 'Kojo', 'Score' => 74],
    ['Student' => 'Esi', 'Score' => 91],
];
$exporters = [
    new CsvExporter('Lab Scores', '2026-12-25'),
    new MarkdownExporter('Lab Scores', '2026-12-25'),
];
foreach ($exporters as $exporter) {
    echo strtoupper($exporter->getFileExtension()) . PHP_EOL;
    echo $exporter->export($rows);
    $file = saveReport($exporter, $rows, 'lab-scores');
    echo 'Saved: output/' . basename($file) . PHP_EOL;
}
try {
    new ReportExporter('Lab Scores', '2026-12-25');
} catch (Error $e) {
    echo 'Abstract exporter cannot be instantiated.' . PHP_EOL;
}
