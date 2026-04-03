<?php 
include '../header.php'; 
include 'db_connect.php'; 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Chọn Chủ Đề - Game Phi Tiêu</title>
  <link rel="stylesheet" href="../game_1/game1.css">
  <style>
    .theme-container { max-width: 900px; margin: 60px auto; padding: 0 20px; }
    .theme-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; margin-top: 40px; }
    .theme-card {
      background: rgba(255, 240, 245, 0.9);
      border-radius: 20px;
      padding: 30px 20px;
      text-align: center;
      box-shadow: 0 8px 24px rgba(255, 105, 180, 0.22);
      transition: all 0.3s ease;
      cursor: pointer;
      border: 3px solid #ff8fab;
    }
    .theme-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 16px 40px rgba(255, 105, 180, 0.4);
      border-color: #f06292;
    }
    .theme-card h3 { color: #f06292; font-size: 1.6rem; margin: 15px 0 10px; }
    .theme-card p { color: #6d4a5c; font-size: 1.1rem; }
    .icon { font-size: 3.5rem; margin-bottom: 10px; }
  </style>
</head>
<body>

<div class="theme-container">
  <h1 style="color: #f06292; text-align: center; margin-bottom: 20px;">Chọn Chủ Đề - Game Phi Tiêu</h1>
  <p style="text-align: center; font-size: 1.3rem; color: #6d4a5c; margin-bottom: 50px;">
    Chọn chủ đề bạn muốn thử sức nhé! 🎯
  </p>

  <div class="theme-grid">
    <?php
    $sql = "SELECT t.matheloai, t.tentheloai, 
            COUNT(c.id) AS cau_hien_co
            FROM theloai t
            LEFT JOIN chitietcauhoi c ON t.matheloai = c.matheloai
            WHERE t.matrochoi = 2
            GROUP BY t.matheloai
            ORDER BY t.matheloai ASC";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        $matheloai = $row['matheloai'];
        $tentheloai = htmlspecialchars($row['tentheloai']);
        $cau_hien_co = $row['cau_hien_co'] ?: 0;

        $icon = '🎯';

        echo '
        <a href="choose-level.php?theme=' . $matheloai . '" class="theme-card" style="text-decoration:none;">
          <div class="icon">' . $icon . '</div>
          <h3>' . $tentheloai . '</h3>
          <p>' . $cau_hien_co . ' câu</p>
        </a>';
      }
    } else {
      echo '<p style="text-align:center; color:#ff6b6b; font-size:1.4rem;">Chưa có chủ đề nào cho game Phi Tiêu.</p>';
    }

    $conn->close();
    ?>
  </div>
</div>

<?php include '../footer.php'; ?>
</body>
</html>