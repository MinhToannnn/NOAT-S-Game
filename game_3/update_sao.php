<?php
session_start();
include 'db_connect.php';

header('Content-Type: text/plain; charset=utf-8');

if (!isset($_SESSION['email']) || empty($_SESSION['email'])) {
    echo "Lỗi: Chưa đăng nhập!";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Phương thức không hợp lệ!";
    exit;
}

$sao_moi       = isset($_POST['sao'])       ? (int)$_POST['sao']       : 0;
$level         = isset($_POST['level'])     ? (int)$_POST['level']     : 0;
$matheloai     = isset($_POST['matheloai']) ? (int)$_POST['matheloai'] : 0;

$email = $_SESSION['email'];

// Kiểm tra giá trị hợp lệ
if ($sao_moi < 0 || $sao_moi > 5 || $level < 1 || $matheloai < 1) {
    echo "Dữ liệu không hợp lệ!";
    exit;
}

// Lấy sao cao nhất hiện tại của level này
$sql_max = "SELECT sao_cao_nhat FROM sao_level 
            WHERE email = ? AND matheloai = ? AND level = ?";
$stmt_max = $conn->prepare($sql_max);
$stmt_max->bind_param("sii", $email, $matheloai, $level);
$stmt_max->execute();
$result_max = $stmt_max->get_result();
$sao_cao_nhat = ($result_max->num_rows > 0) ? (int)$result_max->fetch_assoc()['sao_cao_nhat'] : 0;
$stmt_max->close();

// Tính phần sao sẽ cộng thêm vào tổng
$sao_them = max(0, $sao_moi - $sao_cao_nhat);

// Cập nhật / insert sao cao nhất của level
$sql_upsert = "INSERT INTO sao_level (email, matheloai, level, sao_cao_nhat)
               VALUES (?, ?, ?, ?)
               ON DUPLICATE KEY UPDATE sao_cao_nhat = GREATEST(sao_cao_nhat, ?)";
$stmt_upsert = $conn->prepare($sql_upsert);
$stmt_upsert->bind_param("siiii", $email, $matheloai, $level, $sao_moi, $sao_moi);
$stmt_upsert->execute();
$stmt_upsert->close();

// Nếu có sao tăng thêm → cộng vào tổng sao
if ($sao_them > 0) {
    $sql_total = "UPDATE dangki SET ngoisao = ngoisao + ? WHERE email = ?";
    $stmt_total = $conn->prepare($sql_total);
    $stmt_total->bind_param("is", $sao_them, $email);
    $stmt_total->execute();
    $stmt_total->close();
}

echo "OK";
$conn->close();
?>