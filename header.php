<?php
// Đảm bảo session luôn được khởi động
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// === Định nghĩa BASE_URL động (fix lỗi ngrok + local) ===
$is_ngrok = (strpos($_SERVER['HTTP_HOST'] ?? '', 'ngrok') !== false ||
             strpos($_SERVER['HTTP_HOST'] ?? '', 'ngrok-free.dev') !== false);

define('BASE_URL', $is_ngrok ? '/' : '/PHP/DOAN/');

// Nếu cần đường dẫn file hệ thống (include/require)
define('BASE_PATH', __DIR__ . '/');  // thư mục hiện tại của file header này

// Kết nối DB để lấy số sao
include BASE_PATH . 'db_connect.php';  // dùng BASE_PATH để an toàn

// Lấy số sao nếu đã đăng nhập
$current_stars = 0;
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];
    $sql = "SELECT ngoisao FROM dangki WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $current_stars = (int)$row['ngoisao'];
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NOAT's GAME - Học tiếng Anh qua trò chơi</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Orbitron:wght@500;700;900&display=swap" rel="stylesheet">

    <!-- CSS tổng hợp - dùng BASE_URL để ổn định -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/main.css">
</head>
<body>

    <header class="main-header">
        <div class="container header-inner">
            <!-- Logo -->
            <a href="<?php echo BASE_URL; ?>index.php" class="logo-link">
                <img src="<?php echo BASE_URL; ?>img/logo.png" alt="NOAT's GAME" class="logo">
            </a>

            <!-- Navigation + Auth -->
            <nav class="main-nav">
                <ul class="nav-list">
                    <li><a href="<?php echo BASE_URL; ?>index.php" class="nav-link">Trang chủ</a></li>
                    <li><a href="#" class="nav-link">Các trò chơi</a></li>
                    <li><a href="#" class="nav-link">Hướng dẫn</a></li>
                </ul>

                <div class="auth-buttons">
                    <?php if (isset($_SESSION['user']) && !empty($_SESSION['user'])): ?>
                        <!-- Đã đăng nhập: tên + số sao + Đăng xuất -->
                        <div class="user-profile">
                            <span class="user-icon">👤</span>
                            <span class="user-name">
                                Xin chào, <strong><?= htmlspecialchars($_SESSION['user']) ?></strong>!
                            </span>
                            <span class="user-stars">
                                <strong><?= $current_stars ?></strong> ⭐
                            </span>
                        </div>
                        <a href="<?php echo BASE_URL; ?>logout.php" class="btn-logout">Đăng xuất</a>
                    <?php else: ?>
                        <!-- Chưa đăng nhập -->
                        <a href="<?php echo BASE_URL; ?>dangnhap.php" class="btn-login">Đăng nhập</a>
                        <a href="<?php echo BASE_URL; ?>dangki.php" class="btn-register">Đăng ký</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>