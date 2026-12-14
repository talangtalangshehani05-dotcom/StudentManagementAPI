
<?php

header("Content-Type: application/json");

require_once "student_data.php";

$students = getStudents();

echo json_encode([
    "success" => true,
    "students" => $students
], JSON_PRETTY_PRINT);

?>
