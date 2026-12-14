
<?php

$apiUrl = getenv("API_URL") ?: "http://localhost/StudentManagementAPI/api/students.php";

$response = file_get_contents($apiUrl);
$data = json_decode($response, true);

if ($data["success"] === true && count($data["students"]) === 3) {
    echo "TEST PASSED: Student API is working!";
} else {
    echo "TEST FAILED: Student API has an error.";
}

?>
