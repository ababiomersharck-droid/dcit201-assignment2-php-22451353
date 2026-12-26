<?php
declare(strict_types=1);
// Mershack Ababio Eyiram | 22451353 | Q1
require __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22451353', ' Mershack Ababio Eyiram ');
echo 'Name: ' . $record->getName() . PHP_EOL;
echo 'Empty average: ' . $record->getAverage() . PHP_EOL;
foreach ([['DCIT 201', 82.0], ['MATH 201', 74.0], ['STAT 201', 68.0],
          ['PHYS 201', 101.0], ['DCIT 201', 90.0], ['bad-code', 50.0]] as [$code, $score]) {
    echo "$code ($score): " . ($record->addScore($code, $score) ? 'added' : 'rejected') . PHP_EOL;
}
echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;
foreach (['DCIT 201', 'MATH 201', 'STAT 201', 'NONE 000'] as $code) {
    echo "$code grade: " . $record->getGrade($code) . PHP_EOL;
}
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name rejected: ' . $e->getMessage() . PHP_EOL;
}
try {
    echo $record->scores;
} catch (Error $e) {
    echo 'Private scores protected.' . PHP_EOL;
}
try {
    $record->studentId = '12345678';
} catch (Error $e) {
    echo 'Readonly ID protected.' . PHP_EOL;
}
try {
    new StudentRecord('123', 'Test');
} catch (InvalidArgumentException $e) {
    echo 'Invalid ID rejected.' . PHP_EOL;
}
