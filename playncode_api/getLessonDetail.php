<?php
include "db.php";
$lesson_id = $_GET['lesson_id'];
$language = $_GET['language'];

$query = "SELECT * FROM lesson_details 
          WHERE lesson_id = $lesson_id 
          AND language = '$language'";
$result = mysqli_query($conn, $query);

if ($row = mysqli_fetch_assoc($result)) {
    echo json_encode([
        "status" => true,
        "data" => [
            "title" => $row['title'],
            "description" => $row['description'],
            "content" => $row['content'],
            "code_block" => $row['code_block'],
            "lesson_badge" => $row['lesson_badge']
        ]
    ]);
} else {
    echo json_encode([
        "status" => false
    ]);
}


