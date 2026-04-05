<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "playncode_db");

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'] ?? '';
$new_password = $data['new_password'] ?? '';

if (empty($email) || empty($new_password)) {
    echo json_encode([
        "status" => "error",
        "message" => "Missing fields"
    ]);
    exit;
}

$check = $conn->prepare("SELECT id FROM users WHERE email=?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Email not registered"
    ]);
    exit;
}

$hashed = password_hash($new_password, PASSWORD_DEFAULT);

$update = $conn->prepare("UPDATE users SET password=? WHERE email=?");
$update->bind_param("ss", $hashed, $email);
$update->execute();

echo json_encode([
    "status" => "success",
    "message" => "Password updated successfully"
]);
