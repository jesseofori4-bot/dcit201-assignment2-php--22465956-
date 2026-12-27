<?php
declare(strict_types=1);

// Name: Jesse Kwame Atta Owiredu | ID: 22465956 | Question: Q4 (Abstraction)

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $header = '# ' . $this->title . "\n\n";
        if ($columns === []) {
            return $header;
        }
        $sep = array_fill(0, count($columns), '---');
        return $header . '| ' . implode(' | ', $columns) . " |\n| " . implode(' | ', $sep) . ' |';
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(static fn($v): string => (string) $v, $row);
        return '| ' . implode(' | ', $values) . ' |';
    }
}