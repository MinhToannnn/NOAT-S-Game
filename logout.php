<?php
session_start();

// Xóa toàn bộ session
session_unset();
session_destroy();

// Chuyển hướng về trang chủ hoặc trang đăng nhập
header("Location: index.php"); // Hoặc "dangnhap.php" nếu muốn quay về đăng nhập
exit;
?>