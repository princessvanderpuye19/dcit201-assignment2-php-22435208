<?php

require_once 'StudentRecord.php';
$student = new StudentRecord("Prince Amponsah", 22456785);

var_export('DCIT 201', 87);
var_export('DCIT 204', 73);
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