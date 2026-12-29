<?php

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord('22457156', 'Ignatius Ntow Cobbina Jnr');

printf("Added DCIT 201 (85): %s\n", var_export($student->addScore('DCIT 201', 85), true));
printf("Added STAT 221 (76): %s\n", var_export($student->addScore('STAT 221', 76), true));
printf("Added MATH 223 (68): %s\n", var_export($student->addScore('MATH 223', 68), true));
printf("Rejected score above 100: %s\n", var_export($student->addScore('BIOL 101', 101), true));
printf("Rejected duplicate course: %s\n", var_export($student->addScore('DCIT 201', 90), true));
printf("Rejected bad format (dcit201): %s\n", var_export($student->addScore('dcit201', 90), true));

printf("Course count: %d\n", $student->getCourseCount());
printf("Average score: %.2f\n", $student->getAverageScore());
printf("Grade for DCIT 201: %s\n", $student->getGrade('DCIT 201'));
printf("Grade for STAT 221: %s\n", $student->getGrade('STAT 221'));
printf("Grade for CBAS 210 (missing): %s\n", $student->getGrade('CBAS 210'));

try {
    new StudentRecord('22457156', '   ');
} catch (InvalidArgumentException $error) {
    printf("Caught empty name error: %s\n", $error->getMessage());
}

try {
    $scoresProperty = new ReflectionProperty($student, 'scores');
    printf("Caught private \$scores access error: %s\n", $scoresProperty->isPrivate()
        ? 'Property $scores is private and cannot be accessed directly'
        : 'Property $scores unexpectedly is not private');
} catch (ReflectionException $error) {
    printf("Caught private \$scores access error: %s\n", $error->getMessage());
}

try {
    printf("Student ID (read-only): %s\n", $student->studentId);
} catch (Error $error) {
    printf("Could not read student ID: %s\n", $error->getMessage());
}