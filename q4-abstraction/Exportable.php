<?php
declare(strict_types=1);

// Name: Jesse Kwame Atta Owiredu | ID: 22465956 | Question: Q4 (Abstraction)

interface Exportable
{
    /** @param array<int, array<string, string|int|float>> $rows */
    public function export(array $rows): string;

    public function getFileExtension(): string;
}