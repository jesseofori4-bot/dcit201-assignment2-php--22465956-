<?php
declare(strict_types=1);

// Name: Jesse Kwame Atta Owiredu | ID: 22465956 | Question: Q1 (Encapsulation)

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('11223344', '  Ama Mensah  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";
echo "Initial average: " . $record->getAverage() . "\n";

var_dump(['add DCIT 201 (84.5)' => $record->addScore('DCIT 201', 84.5)]);
var_dump(['add MATH 205 (72.0)' => $record->addScore('MATH 205', 72.0)]);
var_dump(['add STAT 201 (105.0 - fail)' => $record->addScore('STAT 201', 105.0)]);
var_dump(['add DCIT 201 (duplicate - fail)' => $record->addScore('DCIT 201', 90.0)]);
var_dump(['add dcit201 (bad format - fail)' => $record->addScore('dcit201', 80.0)]);

echo "Courses count: " . $record->getCourseCount() . "\n";
echo "Average: " . $record->getAverage() . "\n";
echo "Grade DCIT 201: " . $record->getGrade('DCIT 201') . "\n";
echo "Grade MATH 205: " . $record->getGrade('MATH 205') . "\n";
echo "Grade CSCD 201 (missing): " . $record->getGrade('CSCD 201') . "\n";

try {
    $record->setName('   ');
} catch (Throwable $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

try {
    new StudentRecord('12345', 'Kofi');
} catch (Throwable $e) {
    echo "Invalid ID rejected: " . $e->getMessage() . "\n";
}

try {
    $record->scores = [];
} catch (Throwable $e) {
    echo "\$scores access rejected: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = '99999999';
} catch (Throwable $e) {
    echo "\$studentId mutation rejected: " . $e->getMessage() . "\n";
}