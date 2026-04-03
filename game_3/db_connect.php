<?php
// db_connect.php - Phiên bản cuối cùng

$servername = "localhost";
$username   = "root";
$password   = "Toan18102004@";
$dbname     = "doan";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    error_log("DB Error: " . $conn->connect_error);
    die("Không thể kết nối cơ sở dữ liệu. Vui lòng thử lại sau!");
}

$conn->set_charset("utf8mb4");
?>