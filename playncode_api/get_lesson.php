<?php
include "db.php";
$id = $_GET['lesson_id'];
$res = mysqli_query($conn,"SELECT * FROM lesson_details WHERE lesson_id=$id");
echo json_encode(mysqli_fetch_assoc($res));
?>
