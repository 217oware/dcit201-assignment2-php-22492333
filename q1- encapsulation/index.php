<?php
declare(strict_types=1);

//Nana Kwame Oware Gyekye - 22492333 question 1

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22492333', 'Nana Oware');

echo $record->addScore('DCIT 201', 85.5) ? "Added\n" : "Rejected\n";
echo $record->addScore('DCIT 202', 72.0) ? "Added\n" : "Rejected\n";

echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;

echo $record->addScore('DCIT 203', 101) ? "Unexpectedly added\n" : "Rejected score\n";
echo $record->addScore('DCIT 201', 90) ? "Unexpectedly added\n" : "Rejected duplicate\n";
echo $record->addScore('DCIT-204', 55) ? "Unexpectedly added\n" : "Rejected course code\n";

echo 'DCIT 201 grade: ' . $record->getGrade('DCIT 201') . PHP_EOL;
echo 'DCIT 999 grade: ' . $record->getGrade('DCIT 999') . PHP_EOL;


try {
    new StudentRecord('22492333', '   ');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    echo $record->scores;
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}