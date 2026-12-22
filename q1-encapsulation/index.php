<?php
declare(strict_types=1);

// Name: Joseph Nuakoh
// Student ID: 22490011
// Question 1: Encapsulation Testing

require_once 'StudentRecord.php';

try {
    $student = new StudentRecord("22490011", "Joseph Nuakoh");

    echo "STUDENT ACADEMIC RECORD\n";
    echo "Student ID: " . $student->studentId . "\n";
    echo "Student Name: " . $student->getName() . "\n\n";

    echo "ADDING COURSE SCORES\n";

    echo "DCIT 201: " . ($student->addScore("DCIT 201", 85.0) ? "Accepted" : "Rejected") . "\n";
    echo "MATH 121: " . ($student->addScore("MATH 121", 77.0) ? "Accepted" : "Rejected") . "\n";
    echo "STAT 111: " . ($student->addScore("STAT 111", 72.0) ? "Accepted" : "Rejected") . "\n";

    echo "\nINVALID SCORE TESTS\n";

    echo "Score above 100: " . ($student->addScore("DCIT 202", 105.0) ? "Accepted" : "Rejected") . "\n";
    echo "Duplicate course: " . ($student->addScore("DCIT 201", 90.0) ? "Accepted" : "Rejected") . "\n";
    echo "Bad course code: " . ($student->addScore("dcit201", 80.0) ? "Accepted" : "Rejected") . "\n";

    echo "\nACADEMIC SUMMARY\n";
    echo "Number of courses: " . $student->getCourseCount() . "\n";
    echo "Average score: " . number_format($student->getAverage(), 2) . "\n";

    echo "\nGRADES\n";
    echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
    echo "MATH 121: " . $student->getGrade("MATH 121") . "\n";
    echo "STAT 111: " . $student->getGrade("STAT 111") . "\n";
    echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";

    echo "\nENCAPSULATION TESTS\n";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Empty name: Rejected\n";
    }

    try {
        var_dump($student->scores);
    } catch (Error $e) {
        echo "Private scores access: Blocked\n";
    }

    try {
        $student->studentId = "12345678";
    } catch (Error $e) {
        echo "Readonly student ID modification: Blocked\n";
    }

} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
