<?php
declare(strict_types=1);

// Name: Jesse Kwame Atta Owiredu | ID: 22465956 | Question: Q4 (Abstraction)

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['student' => 'Ama',  'score' => 88],
    ['student' => 'Kwame', 'score' => 76],
    ['student' => 'Esi',   'score' => 92],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-27');
$md  = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-27');

echo "--- CSV ---\n" . $csv->export($rows) . "\n\n";
echo "--- Markdown ---\n" . $md->export($rows) . "\n\n";

echo "Saved CSV: " . saveReport($csv, $rows, 'lab_scores') . "\n";
echo "Saved MD:  " . saveReport($md, $rows, 'lab_scores') . "\n";

try {
    // @phpstan-ignore-next-line
    new ReportExporter('Test', '2026-12-27');
} catch (Throwable $e) {
    echo "Cannot instantiate ReportExporter: " . $e->getMessage() . "\n";
}