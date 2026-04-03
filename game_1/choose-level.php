<?php 
include '../header.php'; 
include 'db_connect.php'; 

// Yêu cầu đăng nhập để chọn level
if (!isset($_SESSION['user'])) {
    header("Location: ../dangnhap.php");
    exit;
}

$matheloai = isset($_GET['theme']) ? (int)$_GET['theme'] : 0;

if ($matheloai <= 0) {
    header("Location: choose-theme.php");
    exit;
}

// Lấy tên chủ đề
$sql = "SELECT tentheloai FROM theloai WHERE matheloai = $matheloai LIMIT 1";
$res = $conn->query($sql);
$theme_name = ($res->num_rows > 0) ? $res->fetch_assoc()['tentheloai'] : 'Chủ đề không tồn tại';

// Lấy các level có sẵn cho chủ đề này
$sql_levels = "SELECT DISTINCT `level` FROM chitiettu WHERE matheloai = $matheloai ORDER BY `level` ASC";
$result_levels = $conn->query($sql_levels);
$levels = [];
if ($result_levels->num_rows > 0) {
    while ($row = $result_levels->fetch_assoc()) {
        $levels[] = $row['level'];
    }
}

// Lấy email người dùng để query sao cao nhất
$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Chọn Level - <?= htmlspecialchars($theme_name) ?></title>
  <link rel="stylesheet" href="../game_1/game1.css">
  <style>
    .level-container { max-width: 900px; margin: 60px auto; padding: 0 20px; }
    .level-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; margin-top: 40px; }
    .level-card {
      background: rgba(255, 240, 245, 0.9);
      border-radius: 20px;
      padding: 30px 20px;
      text-align: center;
      box-shadow: 0 8px 24px rgba(255, 105, 180, 0.22);
      transition: all 0.3s ease;
      cursor: pointer;
      border: 3px solid #ff8fab;
    }
    .level-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 16px 40px rgba(255, 105, 180, 0.4);
      border-color: #f06292;
    }
    .level-card h3 { color: #f06292; font-size: 1.8rem; margin: 15px 0 10px; }
    .level-card p { color: #6d4a5c; font-size: 1.1rem; }
    .icon { font-size: 3.5rem; margin-bottom: 10px; }
    .high-score { font-size: 1.1rem; color: #ffd700; margin-top: 10px; font-weight: bold; }
  </style>
</head>
<body>

<div class="level-container">
  <h1 style="color: #f06292; text-align: center; margin-bottom: 20px;">Chọn Level - <?= htmlspecialchars($theme_name) ?></h1>
  <p style="text-align: center; font-size: 1.3rem; color: #6d4a5c; margin-bottom: 50px;">
    Chọn level bạn muốn thử sức nhé! 🌟
  </p>

  <div class="level-grid">
    <?php
    if (!empty($levels)) {
        foreach ($levels as $lvl) {
            // Lấy sao cao nhất cho level này
            $sql_high = "SELECT sao_cao_nhat FROM sao_level WHERE email = ? AND matheloai = ? AND level = ?";
            $stmt_high = $conn->prepare($sql_high);
            $stmt_high->bind_param("sii", $email, $matheloai, $lvl);
            $stmt_high->execute();
            $result_high = $stmt_high->get_result();
            $high_sao = ($result_high->num_rows > 0) ? $result_high->fetch_assoc()['sao_cao_nhat'] : 0;
            $stmt_high->close();

            echo '
            <a href="game1.php?theme=' . $matheloai . '&level=' . $lvl . '" class="level-card" style="text-decoration:none;">
              <div class="icon">⭐</div>
              <h3>Level ' . $lvl . '</h3>
              <p>Thử thách chờ bạn!</p>
              <p class="high-score">Sao cao nhất: ' . $high_sao . ' ⭐</p>
            </a>';
        }
    } else {
        echo '<p style="text-align:center; color:#ff6b6b; font-size:1.4rem;">Chưa có level nào cho chủ đề này.</p>';
    }

    $conn->close();
    ?>
  </div>
</div>

<?php include '../footer.php'; ?>
</body>
</html>