<?php
// Name: Gbli Christian Tetteh
// Student ID: 22447916
// Question 1:  Testing

require_once "StudentRecord.php";

echo "<pre>";

try {

    // Create student record
    $student = new StudentRecord("22447916", "Christian");

    echo "Student ID: " . $student->studentId . "\n";
    echo "Student Name: " . $student->getName() . "\n\n";

    // Add valid scores
    echo "ADDING VALID SCORES\n";

    var_dump($student->addScore("DCIT 201", 85));
    var_dump($student->addScore("DCIT 203", 76));
    var_dump($student->addScore("MATH 121", 68));
    var_dump($student->addScore("STAT 111", 52));

    // Test invalid scores
    echo "\nTESTING INVALID INPUTS\n";

    echo "Score above 100: ";
    var_dump($student->addScore("DCIT 205", 120));

    echo "Duplicate course: ";
    var_dump($student->addScore("DCIT 201", 90));

    echo "Invalid course format: ";
    var_dump($student->addScore("DCIT201", 70));

    echo "Negative score: ";
    var_dump($student->addScore("DCIT 207", -10));

    // Display course count
    echo "\nTotal Courses: ";
    echo $student->getCourseCount() . "\n";

    // Display average
    echo "Average Score: ";
    echo $student->getAverage() . "\n";

    // Display grades
    echo "\nCOURSE GRADES\n";

    echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
    echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
    echo "MATH 121: " . $student->getGrade("MATH 121") . "\n";
    echo "STAT 111: " . $student->getGrade("STAT 111") . "\n";

    echo "DCIT 209: " . $student->getGrade("DCIT 209") . "\n";

    // Test changing name
    echo "\nTESTING NAME CHANGE\n";

    $student->setName("  Christian Gbli  ");

    echo "Updated Name: " . $student->getName() . "\n";

    // Test empty name
    echo "\nTESTING EMPTY NAME\n";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }

    // Test private property access
    echo "\nTESTING PRIVATE SCORES\n";

    try {
        echo $student->scores["DCIT 201"];
    } catch (Error $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }

    // Test readonly student ID
    echo "\nTESTING READONLY STUDENT ID\n";

    try {
        $student->studentId = "12345678";
    } catch (Error $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }

    // Test invalid student ID
    echo "\nTESTING INVALID STUDENT ID\n";

    try {
        $invalidStudent = new StudentRecord("12345", "John");
    } catch (InvalidArgumentException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }

    // Test empty initial record
    echo "\nTESTING EMPTY RECORD\n";

    $emptyStudent = new StudentRecord("12345678", "Ama");

    echo "Course Count: " . $emptyStudent->getCourseCount() . "\n";
    echo "Average: " . $emptyStudent->getAverage() . "\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

echo "</pre>";