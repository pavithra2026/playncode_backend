<?php
include "db.php";

$lesson_id = $_GET['lesson_id'];
$language  = $_GET['language'];

$query = "SELECT * FROM coding_questions
          WHERE lesson_id = $lesson_id
          AND language = '$language'";

$result = mysqli_query($conn, $query);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
