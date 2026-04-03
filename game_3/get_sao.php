<?php
session_start();
include 'db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['email']) || empty($_SESSION['email'])) {
    echo json_encode(['ngoisao' => 0]);
    exit;
}

$email = $_SESSION['email'];

$sql = "SELECT ngoisao FROM dangki WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode(['ngoisao' => (int)$row['ngoisao']]);
} else {
    echo json_encode(['ngoisao' => 0]);
}

$stmt->close();
$conn->close();
?>