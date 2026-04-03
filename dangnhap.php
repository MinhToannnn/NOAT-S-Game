<?php
session_start();
include 'db_connect.php'; // Đảm bảo file này tồn tại và tạo $conn

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $matkhau = trim($_POST['matkhau'] ?? '');

    if (empty($email) || empty($matkhau)) {
        $error = "Vui lòng điền đầy đủ email và mật khẩu!";
    } else {
        $sql = "SELECT * FROM dangki WHERE email = ?";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            $error = "Lỗi chuẩn bị câu lệnh: " . $conn->error;
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();

                // Lưu ý: Hiện tại đang so sánh trực tiếp (không an toàn)
                // Sau khi sửa bảng dùng VARCHAR và hash, thay bằng password_verify
                if ($matkhau === $user['matkhau']) {
                    $_SESSION['user'] = $user['ten'];
                    $_SESSION['email'] = $user['email'];

                    // Chuyển hướng sau khi đăng nhập thành công
                    // Bạn có thể đổi thành game1.php, choose-theme.php, v.v.
                    header("Location: index.php");
                    exit;
                } else {
                    $error = "Mật khẩu không đúng!";
                }
            } else {
                $error = "Email này chưa được đăng ký!";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Đăng Nhập - Bé học vui</title>
  <link rel="stylesheet" href="../game_1/game1.css">
  <style>
    body {
      background: linear-gradient(to bottom, #fff5f8, #ffe4ec);
      font-family: "Segoe UI", system-ui, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }
    .login-container {
      background: rgba(255, 240, 245, 0.92);
      border-radius: 24px;
      padding: 50px 40px;
      width: 100%;
      max-width: 420px;
      box-shadow: 0 12px 36px rgba(255, 105, 180, 0.35);
      border: 2px solid #ff8fab;
      text-align: center;
    }
    h2 {
      color: #f06292;
      font-size: 2.2rem;
      margin-bottom: 30px;
    }
    .form-group {
      margin-bottom: 25px;
      text-align: left;
    }
    label {
      display: block;
      color: #6d4a5c;
      margin-bottom: 8px;
      font-weight: 600;
    }
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 14px 16px;
      border: 2px solid #ff8fab;
      border-radius: 12px;
      font-size: 1.1rem;
      background: white;
      transition: all 0.3s;
    }
    input:focus {
      outline: none;
      border-color: #f06292;
      box-shadow: 0 0 0 4px rgba(240, 98, 146, 0.3);
    }
    .btn-login {
      background: #ff8fab;
      color: white;
      border: none;
      padding: 16px 40px;
      font-size: 1.2rem;
      font-weight: 600;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.3s;
      width: 100%;
      margin-top: 15px;
    }
    .btn-login:hover {
      background: #f06292;
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(240, 98, 146, 0.5);
    }
    .error {
      color: #ff6b6b;
      font-size: 1.1rem;
      margin: 15px 0;
      min-height: 24px;
    }
    .link {
      margin-top: 25px;
      color: #6d4a5c;
      font-size: 1.05rem;
    }
    .link a {
      color: #f06292;
      text-decoration: none;
      font-weight: 600;
    }
    .link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="login-container">
  <h2>Đăng Nhập</h2>

  <?php if ($error): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <form method="POST" autocomplete="off">
    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required placeholder="Nhập email của bạn" autocomplete="email">
    </div>

    <div class="form-group">
      <label for="matkhau">Mật khẩu</label>
      <input type="password" id="matkhau" name="matkhau" required placeholder="Nhập mật khẩu" autocomplete="current-password">
    </div>

    <button type="submit" class="btn-login">Đăng Nhập</button>
  </form>

  <div class="link">
    Chưa có tài khoản? <a href="dangki.php">Đăng ký ngay</a>
  </div>
</div>

</body>
</html>