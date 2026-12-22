<?php
// Name: Xixeshi-Adonu Daniel | Student ID: 22477325 | Question 1
declare(strict_types=1);
require_once 'StudentRecord.php';

echo "=== Creating Student Record ===\n";
$student = new StudentRecord("22472325", "  Fialor Mensah  ");
echo "ID: " . $student->studentId . "\n";
echo "Name: " . $student->getName() . "\n\n";

echo "=== Adding Valid Scores ===\n";
var_dump($student->addScore("DCIT 201", 83.5)); 
var_dump($student->addScore("DCIT 203", 73.0));
var_dump($student->addScore("MATH 121", 62.0)); 
echo "\n";

echo "=== Rejecting Invalid Scores & Course Codes ===\n";
echo "Score above 100: ";
var_dump($student->addScore("STAT 111", 105));

echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90));  

echo "Badly formatted course code: ";
var_dump($student->addScore("dcit205", 78));  
echo "\n";

echo "=== Average & Grades ===\n";
echo "Course Count: " . $student->getCourseCount() . "\n";
echo "DCIT 201 Score: " . $student->getScore("DCIT 201") . "\n";
echo "Average Score: " . $student->getAverage() . "\n";
echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n"; 
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "\n";
echo "MATH 121 Grade: " . $student->getGrade("MATH 121") . "\n";
echo "Unadded Course Grade: " . $student->getGrade("ECON 101") . "\n\n"; // N/A

echo "=== Encapsulation & Validation Checks (try/catch) ===\n";

// Empty name rejected
try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

// Private $scores cannot be accessed from outside
// Accessing a private property throws an Error (subclass of Throwable)
try {
    echo $student->scores["DCIT 201"];
} catch (Error $e) {
    echo "Private \$scores blocked: " . $e->getMessage() . "\n";
}

// Test C: Readonly $studentId cannot be changed
try {
    $student->studentId = "10000001";
} catch (Error $e) {
    echo "Readonly \$studentId blocked: " . $e->getMessage() . "\n";
}