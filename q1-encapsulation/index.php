<?php
/*
 * Name:VANDERPUYE PRINCESS
 * Student ID:22435208
 * Question: 1 (Encapsulation)
 */

declare(strict_types=1);

require_once 'StudentRecord.php';
$student = new StudentRecord('22456785', 'Prince Amponsah');

var_export('DCIT 201', true);
var_export('DCIT 204', true);
var_dump('MATH 334', 65);

var_dump('DCIT 207', 110.0);
var_dump('dcit201', 85);
var_dump('DCIT 201', 90);


echo "Courses Count: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";
echo "DCIT 201 Grade: " . $student->getGrade('DCIT 201') . "\n";
echo "DCIT 203 Grade: " . $student->getGrade('DCIT 203') . "\n";
echo "STAT 201 Grade: " . $student->getGrade('STAT 201') . "\n"; 

try {
    $student->setName('   ');
} catch (Throwable $e) {
    echo "Empty name error: {$e->getMessage()}\n";
}

try {
    echo $student->getGrade('DCIT 201');
} catch (Throwable $e) {
    echo "Private access error: {$e->getMessage()}\n";
}

echo "Student ID is immutable.\n";{
    
}