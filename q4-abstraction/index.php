<?php
// Name:Nyamaah Ronald| Student ID:22455201| Question 4
declare(strict_types=1);

require __DIR__ . '/exporters.php';

$rows = [
    ['Student ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['Student ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '10000003', 'Name' => 'Esi Quaye', 'Score' => 64],
];

$date = date('Y-m-d');
$exporters = [
    new CsvExporter('Lab Scores', $date),
    new MarkdownExporter('Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Lab Scores', $date);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
