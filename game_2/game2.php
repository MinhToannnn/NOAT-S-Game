<?php 
include '../header.php'; 
include 'db_connect.php'; 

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

// Lấy 5 câu hỏi ngẫu nhiên
$sql_questions = "SELECT id, cauhoi, dapan_1, dapan_2, dapan_3, dapan_4, dapan_dung 
                  FROM chitietcauhoi 
                  WHERE matheloai = $matheloai AND level = $level 
                  ORDER BY RAND() LIMIT 5";

$result = $conn->query($sql_questions);

$questions = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $correct_answer = trim($row['dapan_dung']);

        $answers = [
            ['text' => trim($row['dapan_1'])],
            ['text' => trim($row['dapan_2'])],
            ['text' => trim($row['dapan_3'])],
            ['text' => trim($row['dapan_4'])]
        ];

        shuffle($answers);

        foreach ($answers as &$ans) {
            $ans['is_correct'] = (strtolower($ans['text']) === strtolower($correct_answer));
        }
        unset($ans);

        $questions[] = [
            'id'           => $row['id'],
            'cauhoi'       => $row['cauhoi'],
            'answers'      => $answers,
            'correct_text' => $correct_answer
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Phi Tiêu - Level <?= $level ?> - <?= htmlspecialchars($theme_name) ?></title>
  <link rel="stylesheet" href="../game_1/game1.css">
  <style>
    #stars { font-size: 1.5rem; color: #ffd700; margin-bottom: 20px; text-align: center; }
    .question { font-size: 1.6rem; color: #6d4a5c; margin: 20px 0; text-align: center; }
    .answer-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr); /* 4 đáp án nằm ngang 1 hàng */
      gap: 20px 40px; /* khoảng cách ngang rộng để đẹp */
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }
    .lock-wrapper {
      position: relative;
      width: 240px;
      height: 280px;
      margin: 0 auto;
      cursor: pointer;
      text-align: center;
      transition: transform 0.2s ease;
    }
    .lock-wrapper:hover {
      transform: translateY(-6px);
    }
    .lock-icon {
      font-size: 170px;
      line-height: 1;
      filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
      transition: transform 0.3s ease;
    }
    .answer-text {
      margin-top: 8px;
      font-size: 1.3rem;
      color: #6d4a5c;
      font-weight: bold;
    }
    .key-fly {
      position: fixed;
      font-size: 100px;
      left: 50%;
      bottom: -200px;
      transform: translateX(-50%) rotate(-30deg);
      pointer-events: none;
      z-index: 9999;
      opacity: 0;
      transition: all 0.9s cubic-bezier(0.34, 1.56, 0.64, 1);
      will-change: transform, opacity, left, bottom;
    }
    @keyframes unlock {
      0%   { transform: scale(1) rotate(0deg); }
      40%  { transform: scale(1.18) rotate(10deg); }
      70%  { transform: scale(1.08) rotate(-10deg); }
      100% { transform: scale(1.04) rotate(0deg); }
    }
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      20%, 60% { transform: translateX(-8px); }
      40%, 80% { transform: translateX(8px); }
    }
    .correct .lock-icon {
      animation: unlock 1.2s ease-out forwards;
    }
    .wrong .lock-icon {
      animation: shake 0.7s ease-in-out;
    }
    .correct .lock-icon::after {
      content: "🔓";
      position: absolute;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      font-size: 170px;
      opacity: 0;
      animation: fadeIn 0.5s 0.7s forwards;
    }
    @keyframes fadeIn {
      to { opacity: 1; }
    }
    /* Giữ nguyên style popup gốc của bạn */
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
    #popup h3 { color: #f06292; font-size: 2.3rem; margin-bottom: 25px; }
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
    }
    #popup button:hover { 
      background: #f06292; 
      transform: scale(1.08);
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

<div class="key-fly" id="keyFly">🗝️</div>

<div class="level-title" id="levelTitle">Level <?= $level ?> - <?= htmlspecialchars($theme_name) ?></div>

<div id="stars">Sao còn lại: <span id="star-count">5</span> ⭐</div>

<div id="game"></div>

<div class="controls">
  <button class="btn" onclick="playAgain()" id="againBtn" style="display:none; background:#4a90e2;">Chơi lại</button>
  <button class="btn" onclick="window.location.href='choose-level.php?theme=<?= $matheloai ?>'" style="background:#6d4a5c;">Quay lại chọn level</button>
</div>

<div id="message"></div>

<script>
const questions = <?= json_encode($questions, JSON_UNESCAPED_UNICODE) ?>;

let stars         = 5;
let wrongAnswers  = 0;
let correctAnswers = 0;
let currentQuestion = 0;

function loadGame() {
  if (!questions || questions.length === 0) {
    document.getElementById("game").innerHTML = '<p style="color:#ff6b6b; font-size:1.6rem; padding:60px 20px; text-align:center;">Chưa có câu hỏi nào cho level này.</p>';
    return;
  }

  document.getElementById("levelTitle").textContent = "Level <?= $level ?> - <?= htmlspecialchars($theme_name) ?>";
  document.getElementById("star-count").textContent = stars;

  showQuestion(currentQuestion);
}

function showQuestion(index) {
  const q = questions[index];
  let html = `
    <div class="question">${q.cauhoi}</div>
    <div class="answer-grid">
  `;

  q.answers.forEach((ans, idx) => {
    html += `
      <div class="lock-wrapper" onclick="selectAnswer(${idx})" data-index="${idx}">
        <div class="lock-icon">🔒</div>
        <div class="answer-text">${ans.text}</div>
      </div>
    `;
  });

  html += `</div>`;

  document.getElementById("game").innerHTML = html;
}

function selectAnswer(answerIndex) {
  const q = questions[currentQuestion];
  const selectedAns = q.answers[answerIndex];
  const isCorrect = selectedAns.is_correct;

  // Vô hiệu hóa tất cả click để tránh click liên tục
  document.querySelectorAll('.lock-wrapper').forEach(el => {
    el.onclick = null;
    el.style.pointerEvents = 'none';
  });

  // Tính vị trí chính xác của ổ khóa
  const wrapper = document.querySelector(`.lock-wrapper[data-index="${answerIndex}"]`);
  const rect = wrapper.getBoundingClientRect();
  const key = document.getElementById("keyFly");

  // Reset chìa khóa
  key.style.transition = "none";
  key.style.opacity = "0";
  key.style.bottom = "-200px";
  key.style.left = "50%";
  key.style.transform = "translateX(-50%) rotate(-30deg)";
  void key.offsetWidth;

  key.style.opacity = "1";

  // Bay tới đúng vị trí ổ khóa
  setTimeout(() => {
    key.style.transition = "all 0.9s cubic-bezier(0.34, 1.56, 0.64, 1)";
    key.style.bottom = `${window.innerHeight - rect.top - rect.height / 2 - 80}px`;
    key.style.left = `${rect.left + rect.width / 2 - 50}px`;
    key.style.transform = "translateX(0) rotate(0deg) scale(1.15)";
  }, 20);

  // Chờ animation bay + hiệu ứng xong
  setTimeout(() => {
    if (isCorrect) {
      wrapper.classList.add('correct');
      correctAnswers++;

      setTimeout(() => { key.style.opacity = "0"; }, 400);

      setTimeout(() => {
        currentQuestion++;
        if (currentQuestion < questions.length) {
          // Chuyển câu mới
          showQuestion(currentQuestion);
        } else {
          // Chỉ hiện popup khi hoàn thành hết màn chơi
          showPopup(correctAnswers, questions.length, stars);
        }
      }, 2000); // chờ animation mở khóa
    } else {
      wrapper.classList.add('wrong');
      wrongAnswers++;
      stars--;
      document.getElementById("star-count").textContent = stars;

      setTimeout(() => {
        key.style.transition = "all 0.6s ease-out";
        key.style.opacity = "0";
        key.style.bottom = "-300px";
        key.style.transform = "translateX(-50%) rotate(150deg) scale(0.6)";
      }, 600);

      if (stars <= 0) {
        // Chỉ hiện popup khi hết sao
        showPopup(correctAnswers, questions.length, stars);
        return;
      }

      // Cho phép chọn lại đáp án
      setTimeout(() => {
        document.querySelectorAll('.lock-wrapper').forEach((el, i) => {
          el.onclick = () => selectAnswer(i);
          el.style.pointerEvents = 'auto';
        });
      }, 1400);
    }
  }, 950); // thời gian chờ tổng cho animation bay
}

function showPopup(correct, total, starsLeft) {
  let message = (starsLeft <= 0) 
    ? `Hết sao rồi! Bé đã thua cuộc 😢<br>Số câu đúng: <strong>${correct}/${total}</strong>`
    : `Hoàn thành màn chơi! 🎉<br>Số câu đúng: <strong>${correct}/${total}</strong><br>Sao còn lại: <strong>${starsLeft} ⭐</strong>`;

  document.getElementById("popup-message").innerHTML = message;
  document.getElementById("overlay").style.display = "block";
  document.getElementById("popup").style.display = "block";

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
  wrongAnswers = 0;
  correctAnswers = 0;
  currentQuestion = 0;
  document.getElementById("star-count").textContent = stars;
  document.getElementById("againBtn").style.display = "none";
  loadGame();
}

loadGame();
</script>

<?php include '../footer.php'; ?>
</body>
</html>