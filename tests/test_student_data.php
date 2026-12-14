
<?php

require_once __DIR__ . "/../api/student_data.php";

$students = getStudents();

// Check the total number of students
if (count($students) !== 3) {
    die("TEST FAILED: Incorrect number of students.");
}

// Check the first student's information
if (
    $students[0]["name"] !== "Juan Dela Cruz" ||
    $students[0]["course"] !== "BSIT" ||
    $students[0]["year"] !== 2
) {
    die("TEST FAILED: Student information is incorrect.");
}

echo "UNIT TEST PASSED: Student data is correct!";

?>
