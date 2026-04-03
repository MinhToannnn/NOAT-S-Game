<?php
session_start();
include 'db_connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $ten = trim($_POST['ten']);
    $matkhau = $_POST['matkhau'];
    $matkhau_nhaplai = $_POST['matkhau_nhaplai'];

    if (empty($email) || empty($ten) || empty($matkhau) || empty($matkhau_nhaplai)) {
        $error = "Vui lòng điền đầy đủ thông tin!";
    } elseif ($matkhau !== $matkhau_nhaplai) {
        $error = "Mật khẩu nhập lại không khớp!";
    } elseif (strlen($matkhau) < 6) {
        $error = "Mật khẩu phải có ít nhất 6 ký tự!";
    } else {
        // Kiểm tra email đã tồn tại chưa
        $sql_check = "SELECT email FROM dangki WHERE email = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $result = $stmt_check->get_result();

        if ($result->num_rows > 0) {
            $error = "Email này đã được đăng ký!";
        } else {
            // Đăng ký mới với ngoisao = 0
            $sql = "INSERT INTO dangki (email, ten, matkhau, ngoisao) VALUES (?, ?, ?, 0)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $email, $ten, $matkhau);

            if ($stmt->execute()) {
                $success = "Đăng ký thành công! Vui lòng <a href='dangnhap.php'>đăng nhập</a>.";
            } else {
                $error = "Có lỗi xảy ra: " . $conn->error;
            }
            $stmt->close();
        }
        $stmt_check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Đăng Ký - Bé học vui</title>
  <style>
    /* Giữ nguyên style giống trang đăng nhập */
    * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

    body {
      background: linear-gradient(to bottom, #fff5f8, #ffe4ec);
      font-family: "Segoe UI", system-ui, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }
    .register-container {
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
      margin-bottom: 22px;
      text-align: left;
    }
    label {
      display: block;
      color: #6d4a5c;
      margin-bottom: 8px;
      font-weight: 600;
    }
    input[type="email"], input[type="text"], input[type="password"] {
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
    .btn-register {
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
      margin-top: 20px;
    }
    .btn-register:hover {
      background: #f06292;
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(240, 98, 146, 0.5);
    }
    .error, .success {
      font-size: 1.1rem;
      margin: 15px 0;
      min-height: 24px;
    }
    .error { color: #ff6b6b; }
    .success { color: #32e47a; }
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

<div class="register-container">
  <h2>Đăng Ký</h2>

  <?php if ($error): ?>
    <div class="error"><?php echo $error; ?></div>
  <?php endif; ?>
  <?php if ($success): ?>
    <div class="success"><?php echo $success; ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required placeholder="Nhập email của bạn">
    </div>

    <div class="form-group">
      <label for="ten">Tên đăng nhập</label>
      <input type="text" id="ten" name="ten" required placeholder="Nhập tên bạn muốn hiển thị">
    </div>

    <div class="form-group">
      <label for="matkhau">Mật khẩu</label>
      <input type="password" id="matkhau" name="matkhau" required placeholder="Nhập mật khẩu">
    </div>

    <div class="form-group">
      <label for="matkhau_nhaplai">Nhập lại mật khẩu</label>
      <input type="password" id="matkhau_nhaplai" name="matkhau_nhaplai" required placeholder="Nhập lại mật khẩu">
    </div>

    <button type="submit" class="btn-register">Đăng Ký</button>
  </form>

  <div class="link">
    Đã có tài khoản? <a href="dangnhap.php">Đăng nhập ngay</a>
  </div>
</div>

</body>
</html>