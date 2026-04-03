<?php
session_start();
include 'db_connect.php';

if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];
    $sql = "SELECT ngoisao FROM dangki WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        echo (int)$row['ngoisao'];
    } else {
        echo "0";
    }
    $stmt->close();
} else {
    echo "0";
}

$conn->close();
?>