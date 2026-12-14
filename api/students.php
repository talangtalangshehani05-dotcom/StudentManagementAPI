
<?php

header("Content-Type: application/json");

$students = [
    [
        "id" => 1,
        "name" => "Juan Dela Cruz",
        "course" => "BSIT",
        "year" => 2
    ],
    [
        "id" => 2,
        "name" => "Maria Santos",
        "course" => "BSCS",
        "year" => 3
    ],
    [
        "id" => 3,
        "name" => "Pedro Reyes",
        "course" => "BSIT",
        "year" => 1
    ]
];

echo json_encode([
    "success" => true,
    "students" => $students
], JSON_PRETTY_PRINT);

?>
