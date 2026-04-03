<?php
// db_connect.php

$servername = "localhost";
$username   = "root";           // thay bằng username của bạn
$password   = "Toan18102004@";               // thay bằng password
$dbname     = "doan";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Để dùng tiếng Việt đúng encoding
$conn->set_charset("utf8mb4");
?>