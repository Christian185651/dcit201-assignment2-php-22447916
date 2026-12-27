<?php
declare(strict_types=1);

// Name: GBLI CHRISTIAN TETTEH
// Student ID: 22447916
// Question 1: Encapsulation

require_once 'StudentRecord.php';

try {
    $student = new StudentRecord(
        "12345678",
        "Christian Gbli"
    );

    echo "STUDENT ACADEMIC RECORD" . PHP_EOL;
    echo "------------------------" . PHP_EOL;

    echo "Student ID: " . $student->studentId . PHP_EOL;
    echo "Student Name: " . $student->getName() . PHP_EOL;

    echo PHP_EOL . "ADDING SCORES" . PHP_EOL;

    $courses = [
        "DCIT 201" => 85.0,
        "DCIT 203" => 76.0,
        "MATH 121" => 68.0,
        "STAT 111" => 92.0
    ];

    foreach ($courses as $course => $score) {
        if ($student->addScore($course, $score)) {
            echo "$course: Score added successfully" . PHP_EOL;
        }
    }

    echo PHP_EOL . "TESTING INVALID SCORES" . PHP_EOL;

    echo "Score above 100: ";
    echo $student->addScore("DCIT 205", 105.0)
        ? "Accepted" : "Rejected";
    echo PHP_EOL;

    echo "Duplicate course: ";
    echo $student->addScore("DCIT 201", 90.0)
        ? "Accepted" : "Rejected";
    echo PHP_EOL;

    echo "Invalid course code: ";
    echo $student->addScore("dcit201", 75.0)
        ? "Accepted" : "Rejected";
    echo PHP_EOL;

    echo PHP_EOL . "ACADEMIC RESULTS" . PHP_EOL;

    foreach ($courses as $course => $score) {
        echo $course
            . " | Score: " . $student->getScore($course)
            . " | Grade: " . $student->getGrade($course)
            . PHP_EOL;
    }

    echo "Total Courses: "
        . $student->getCourseCount() . PHP_EOL;

    echo "Average Score: "
        . $student->getAverage() . PHP_EOL;

    echo "Unregistered Course Grade: "
        . $student->getGrade("DCIT 299")
        . PHP_EOL;

    echo PHP_EOL . "TESTING ENCAPSULATION" . PHP_EOL;

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Empty name rejected: "
            . $e->getMessage() . PHP_EOL;
    }

    try {
        $student->scores = [];
    } catch (Error $e) {
        echo "Private scores access rejected: "
            . $e->getMessage() . PHP_EOL;
    }

    try {
        $student->studentId = "87654321";
    } catch (Error $e) {
        echo "Readonly student ID modification rejected: "
            . $e->getMessage() . PHP_EOL;
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}