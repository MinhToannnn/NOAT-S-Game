<?php
// db_connect.php
$servername = "localhost";
$username   = "root";
$password   = "Toan18102004@";               // thay bằng mật khẩu MySQL của bạn nếu có
$dbname     = "doan";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>