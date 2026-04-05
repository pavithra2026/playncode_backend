<?php
header("Content-Type: application/json");
include "db.php";

// Handle both FORM + JSON
$data = json_decode(file_get_contents("php://input"), true);

$email = $_POST['email'] ?? ($data['email'] ?? '');
$password = $_POST['password'] ?? ($data['password'] ?? '');

if (empty($email) || empty($password)) {
    echo json_encode([
        "status" => "error",
        "message" => "Email and password required"
    ]);
    exit;
}

$stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid credentials"
    ]);
    exit;
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid credentials"
    ]);
    exit;
}

echo json_encode([
    "status" => "success",
    "user" => [
        "id" => $user['id'],
        "name" => $user['name'],
        "email" => $user['email']
    ]
]);
