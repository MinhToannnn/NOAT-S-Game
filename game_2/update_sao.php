<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['email'])) {
    echo "Lỗi: Chưa đăng nhập!";
    exit;
}

$sao = isset($_POST['sao']) ? (int)$_POST['sao'] : 0;
$level = isset($_POST['level']) ? (int)$_POST['level'] : 0;
$matheloai = isset($_POST['matheloai']) ? (int)$_POST['matheloai'] : 0;
$email = $_SESSION['email'];

// Lấy sao cao nhất hiện tại
$sql_max = "SELECT sao_cao_nhat FROM sao_level WHERE email = ? AND matheloai = ? AND level = ?";
$stmt_max = $conn->prepare($sql_max);
$stmt_max->bind_param("sii", $email, $matheloai, $level);
$stmt_max->execute();
$result_max = $stmt_max->get_result();
$max_sao = ($result_max->num_rows > 0) ? $result_max->fetch_assoc()['sao_cao_nhat'] : 0;
$stmt_max->close();

// Nếu cao hơn → update
$sao_them = max(0, $sao - $max_sao);

if ($sao > $max_sao) {
    $sql_update = "INSERT INTO sao_level (email, matheloai, level, sao_cao_nhat) 
                   VALUES (?, ?, ?, ?) 
                   ON DUPLICATE KEY UPDATE sao_cao_nhat = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("siiii", $email, $matheloai, $level, $sao, $sao);
    $stmt_update->execute();
    $stmt_update->close();
}

// Cộng vào tổng sao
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