<?php
// Name:Nyamaah Ronald | Student ID:22455201 | Question 1
declare(strict_types=1);

require __DIR__ . '/StudentRecord.php';

function show(string $label, mixed $value): void
{
    echo $label . ': ' . var_export($value, true) . PHP_EOL;
}

$student = new StudentRecord('12345678', '  Ama Mensah  ');
show('Name', $student->getName());
show('Average with no scores', $student->getAverage());

show('Add DCIT 201, 85', $student->addScore('DCIT 201', 85));
show('Add DCIT 203, 72.5', $student->addScore('DCIT 203', 72.5));
show('Add MATH 223, 48', $student->addScore('MATH 223', 48));
show('Add score 105 (should fail)', $student->addScore('DCIT 205', 105));
show('Add score -1 (should fail)', $student->addScore('DCIT 205', -1));
show('Add duplicate DCIT 201 (should fail)', $student->addScore('DCIT 201', 60));
show('Add dcit201 (should fail)', $student->addScore('dcit201', 60));

show('Score for DCIT 201', $student->getScore('DCIT 201'));
show('Course count', $student->getCourseCount());
show('Average', $student->getAverage());

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'UGRC 110'] as $code) {
    show("Grade for $code", $student->getGrade($code));
}

try {
    new StudentRecord('123', 'Bad ID');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    $student->scores['DCIT 207'] = 100;
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    $student->studentId = '87654321';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
