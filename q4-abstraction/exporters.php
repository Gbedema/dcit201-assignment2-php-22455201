<?php
// Name:Nyammah Ronald| Student ID:22455201| Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output')) {
        mkdir('output');
    }
    $path = "output/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}
