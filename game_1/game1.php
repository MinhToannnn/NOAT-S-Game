<?php 
include '../header.php'; 
include 'db_connect.php'; 

// Yêu cầu đăng nhập
if (!isset($_SESSION['user'])) {
    header("Location: ../dangnhap.php");
    exit;
}

$matheloai = isset($_GET['theme']) ? (int)$_GET['theme'] : 0;
$level = isset($_GET['level']) ? (int)$_GET['level'] : 0;

if ($matheloai <= 0 || $level <= 0) {
    header("Location: choose-theme.php");
    exit;
}

// Lấy tên chủ đề
$sql = "SELECT tentheloai FROM theloai WHERE matheloai = $matheloai LIMIT 1";
$res = $conn->query($sql);
$theme_name = ($res->num_rows > 0) ? $res->fetch_assoc()['tentheloai'] : 'Chủ đề';

// Lấy 5 từ cho level
$sql_words = "SELECT tudung, nghiatiengviet 
              FROM chitiettu 
              WHERE matheloai = $matheloai AND level = $level 
              ORDER BY RAND() LIMIT 5";

$result = $conn->query($sql_words);

$words = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $tudung_trim = trim($row['tudung']); // Xóa space thừa
        $word_upper = strtoupper($tudung_trim);
        $len = strlen($word_upper); // Độ dài thực tế

        $prefill = str_repeat('.', $len);
        $shown_count = max(1, floor($len * 0.35));
        $positions = range(0, $len - 1);
        shuffle($positions);
        $shown = array_slice($positions, 0, $shown_count);

        foreach ($shown as $pos) {
            $prefill[$pos] = $word_upper[$pos];
        }

        $words[] = [
            'num'     => count($words) + 1,
            'word'    => $word_upper,
            'hint'    => $row['nghiatiengviet'],
            'prefill' => $prefill
        ];
    }
}

// Lấy số sao hiện tại
$email = $_SESSION['email'];
$sql_sao = "SELECT ngoisao FROM dangki WHERE email = ?";
$stmt_sao = $conn->prepare($sql_sao);
$stmt_sao->bind_param("s", $email);
$stmt_sao->execute();
$result_sao = $stmt_sao->get_result();
$current_sao = ($result_sao->num_rows > 0) ? $result_sao->fetch_assoc()['ngoisao'] : 0;
$stmt_sao->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Điền Từ - Level <?= $level ?> - <?= htmlspecialchars($theme_name) ?></title>
  <link rel="stylesheet" href="../game_1/game1.css">
  <style>
    #stars { font-size: 1.5rem; color: #ffd700; margin-bottom: 20px; text-align: center; }
    #popup {
      display: none;
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: rgba(255, 240, 245, 0.98);
      padding: 60px 40px;
      border-radius: 30px;
      box-shadow: 0 15px 50px rgba(255, 105, 180, 0.5);
      text-align: center;
      z-index: 1000;
      max-width: 600px;
      width: 90%;
      border: 3px solid #ff8fab;
      animation: popupFadeIn 0.4s ease-out;
    }
    @keyframes popupFadeIn {
      from { opacity: 0; transform: translate(-50%, -70%); }
      to { opacity: 1; transform: translate(-50%, -50%); }
    }
    #popup h3 { color: #f06292; font-size: 2.3rem; margin-bottom: 25px; text-shadow: 0 2px 5px rgba(240, 98, 146, 0.3); }
    #popup p { font-size: 1.4rem; color: #6d4a5c; margin-bottom: 35px; line-height: 1.6; }
    #popup button {
      background: #ff8fab;
      color: white;
      padding: 18px 40px;
      border: none;
      border-radius: 20px;
      cursor: pointer;
      font-size: 1.3rem;
      font-weight: 600;
      transition: all 0.3s;
      box-shadow: 0 6px 20px rgba(255, 105, 180, 0.4);
    }
    #popup button:hover { 
      background: #f06292; 
      transform: scale(1.08);
      box-shadow: 0 10px 30px rgba(240, 98, 146, 0.6);
    }
    #overlay {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.6);
      z-index: 999;
    }
  </style>
</head>
<body>

<div id="overlay"></div>
<div id="popup">
  <h3>Kết quả màn chơi</h3>
  <p id="popup-message"></p>
  <button onclick="closePopup()">Tiếp tục</button>
</div>

<div class="level-title" id="levelTitle">Level <?= $level ?> - <?= htmlspecialchars($theme_name) ?></div>

<div id="stars">Sao còn lại: <span id="star-count">5</span> ⭐</div>

<div id="game"></div>

<div class="controls">
  <button class="btn" onclick="checkAnswers()">Kiểm tra đáp án</button>
  <button class="btn" onclick="playAgain()" id="againBtn" style="display:none; background:#4a90e2;">Chơi lại</button>
  <button class="btn" onclick="window.location.href='choose-level.php?theme=<?= $matheloai ?>'" style="background:#6d4a5c;">Quay lại chọn level</button>
</div>

<div id="message"></div>

<script>
const levelData = <?= json_encode([
    'title' => "Level $level - $theme_name",
    'words' => $words
], JSON_UNESCAPED_UNICODE) ?>;

let stars = 5;
let wrongWords = 0;

function loadGame() {
  if (!levelData || !levelData.words || levelData.words.length === 0) {
    document.getElementById("game").innerHTML = '<p style="color:#ff6b6b; font-size:1.6rem; padding:60px 20px; text-align:center;">Chưa có từ nào cho level này.</p>';
    return;
  }

  document.getElementById("levelTitle").textContent = levelData.title;
  document.getElementById("star-count").textContent = stars;

  let html = "";
  levelData.words.forEach((w, row) => {
    let lettersHtml = "";
    for (let i = 0; i < w.word.length; i++) {
      const pre = w.prefill[i] || '.';
      const value = pre !== '.' ? pre : '';
      const cls = pre !== '.' ? 'hint' : '';
      const readonly = pre !== '.' ? 'readonly' : '';

      lettersHtml += `
        <input type="text" maxlength="1"
               id="in-${row}-${i}"
               value="${value}"
               class="${cls}"
               ${readonly}>
      `;
    }

    html += `
      <div class="word-row">
        <div class="number">${w.num}</div>
        <div class="letter-box">${lettersHtml}</div>
        <div class="hint-text">→ ${w.hint}</div>
      </div>
    `;
  });

  document.getElementById("game").innerHTML = html;
}

function checkAnswers() {
  let correctWords = 0;
  let totalWords = levelData.words.length;
  wrongWords = 0;

  levelData.words.forEach((w, row) => {
    let isWordCorrect = true;
    for (let i = 0; i < w.word.length; i++) {
      const input = document.getElementById(`in-${row}-${i}`);
      if (input && !input.hasAttribute('readonly')) {
        const val = input.value.trim().toUpperCase();
        if (val === w.word[i]) {
          input.classList.add('correct');
          input.classList.remove('wrong');
        } else {
          input.classList.add('wrong');
          input.classList.remove('correct');
          isWordCorrect = false;
        }
      }
    }
    if (isWordCorrect) {
      correctWords++;
    } else {
      wrongWords++;
    }
  });

  // Trừ sao: mỗi từ sai -5 sao
  stars -= (wrongWords * 1);
  if (stars < 0) stars = 0;
  document.getElementById("star-count").textContent = stars;

  const msg = document.getElementById("message");
  if (correctWords === totalWords) {
    msg.textContent = "Tuyệt vời! Bé hoàn thành level này 🎉✨";
    msg.className = "success";
  } else {
    msg.textContent = "Cố lên bé nhé! Còn vài từ nữa thôi 💪";
    msg.className = "error";
  }

  showPopup(correctWords, totalWords, stars);
}

function showPopup(correct, total, starsLeft) {
  document.getElementById("popup-message").innerHTML = `
    Số từ đúng: <strong>${correct}/${total}</strong><br>
    Sao còn lại: <strong>${starsLeft} ⭐</strong>
  `;
  document.getElementById("overlay").style.display = "block";
  document.getElementById("popup").style.display = "block";

  // Lưu sao vào DB qua AJAX
  fetch('update_sao.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `sao=${starsLeft}&level=<?= $level ?>&matheloai=<?= $matheloai ?>`
  }).then(response => response.text()).then(data => {
    console.log(data);
    updateHeaderStars();
  });
}

function closePopup() {
  document.getElementById("overlay").style.display = "none";
  document.getElementById("popup").style.display = "none";
  // Quay về giao diện chọn level
  window.location.href = 'choose-level.php?theme=<?= $matheloai ?>';
}

function updateHeaderStars() {
  fetch('get_sao.php')
    .then(response => response.text())
    .then(data => {
      const headerStars = document.querySelector('.user-stars strong');
      if (headerStars) headerStars.textContent = data;
    });
}

function playAgain() {
  stars = 5;
  wrongWords = 0;
  document.getElementById("star-count").textContent = stars;
  document.querySelectorAll('input[type="text"]').forEach(input => {
    if (!input.hasAttribute('readonly')) {
      input.value = '';
      input.classList.remove('correct', 'wrong');
    }
  });
  document.getElementById("message").textContent = "";
  document.getElementById("message").className = "";
  document.getElementById("againBtn").style.display = "none";
}

// Load trò chơi
loadGame();
</script>

<?php include '../footer.php'; ?>
</body>
</html>