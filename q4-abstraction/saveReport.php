<?php
declare(strict_types=1);

// Name: Jesse Kwame Atta Owiredu | ID: 22465956 | Question: Q4 (Abstraction)

require_once __DIR__ . '/Exportable.php';

/** @param array<int, array<string, string|int|float>> $rows */
function saveReport(Exportable $exporter, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $ext = $exporter->getFileExtension();
    $path = $dir . '/' . $basename . '.' . $ext;
    file_put_contents($path, $exporter->export($rows) . "\n");

    return 'output/' . $basename . '.' . $ext;
}