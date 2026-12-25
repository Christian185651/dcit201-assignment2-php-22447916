# dcit201-assignment2-php-22447916
Student ID: 22447916
Student Name:GBLI CHRISTIAN TETTEH
## EXPECTED OUTPUT

ADDING VALID SCORES
bool(true)
bool(true)
bool(true)
bool(true)

TESTING INVALID INPUTS
Score above 100: bool(false)
Duplicate course: bool(false)
Invalid course format: bool(false)
Negative score: bool(false)

Total Courses: 4
Average Score: 70.25

COURSE GRADES
DCIT 201: A
DCIT 203: B+
MATH 121: C+
STAT 111: D
DCIT 209: N/A

TESTING NAME CHANGE
Updated Name: Christian Mensah

TESTING EMPTY NAME
Error: Student name cannot be empty.

TESTING PRIVATE SCORES
Error: Cannot access private property StudentRecord::$scores

TESTING READONLY STUDENT ID
Error: Cannot modify readonly property StudentRecord::$studentId

TESTING INVALID STUDENT ID
Error: Student ID must contain exactly 8 digits.

TESTING EMPTY RECORD
Course Count: 0
Average: 0



## Description

This project implements a Student Academic Record system using object-oriented programming in PHP.

The system demonstrates encapsulation by protecting student information and course scores from unauthorized modification.

## Difference Between Private and Readonly

## Private
A private property can only be accessed directly within the class in which it is declared.

For example:
private array $scores = [];
This prevents external code from directly modifying student scores.
Scores can only be added through the addScore() method, which validates the course code and score.

## Readonly

A readonly property can only be initialized once and cannot be modified afterward.
For example:
public readonly string $studentId;
 Once the student ID has been initialized, its value cannot be changed.

## Why is studentId public and readonly?

The student ID is public because other parts of the program may need to read it.

It is readonly because a student's identification number should remain unchanged after the record is created.

This ensures that the student's identity remains consistent.

## Why is scores private?
The scores array is private to prevent unauthorized modification.
If the scores were public, external code could add invalid scores or overwrite existing scores without validation.
Making the scores private ensures that all additions go through the addScore() Method