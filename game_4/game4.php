<?php 
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../dangnhap.php");
    exit;
}

include '../header.php'; 
include '../db_connect.php'; 

$theme = isset($_GET['theme']) ? (int)$_GET['theme'] : 0;
$level = isset($_GET['level']) ? (int)$_GET['level'] : 0;

if ($theme < 1 || $level < 0) {
    header("Location: choose-theme.php");
    exit;
}

// Lấy tên chủ đề
$stmt = $conn->prepare("SELECT tentheloai FROM theloai WHERE matheloai = ? LIMIT 1");
$stmt->bind_param("i", $theme);
$stmt->execute();
$res = $stmt->get_result();
$theme_name = $res->num_rows > 0 ? $res->fetch_assoc()['tentheloai'] : 'Chủ đề không tồn tại';
$stmt->close();

// Lấy tất cả câu Listening
$questions = [];
$stmt = $conn->prepare("SELECT id, caudoc, dapan_1, dapan_2, dapan_3, dapan_4, dapan_dung 
                        FROM listening WHERE matheloai = ? AND level = ? ORDER BY id");
$stmt->bind_param("ii", $theme, $level);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $questions[] = $row;
}
$stmt->close();
?>

<main style="min-height: calc(100vh - 220px); padding: 1.5rem 0 6rem;">
    <div class="container" style="max-width: 860px; margin: 0 auto;">
        <h1 style="font-family: 'Orbitron', sans-serif; text-align: center; color: #c2185b; margin: 2.8rem 0 1rem; font-size: 2.6rem;">
            🎧 Listening Practice
            <div style="font-size: 1.6rem; color: #d81b60; margin-top: 0.5rem;">
                <?= htmlspecialchars($theme_name) ?> — Level <?= $level ?>
            </div>
        </h1>

        <div style="text-align: center; margin-bottom: 2.5rem;">
            <div id="stars" style="font-size: 1.9rem; color: #ffd700;">
                Sao còn lại: <strong id="star-count">5</strong> ⭐
            </div>
        </div>

        <div class="game-card" style="background: #fff; border-radius: 1.8rem; box-shadow: 0 16px 48px rgba(240,98,146,0.2); border: 2px solid #ff8fab; position: relative; overflow: hidden; min-height: 580px;">
            <div style="position: absolute; inset: 0; background: linear-gradient(135deg, #ffebee, #ffcdd2, #ff8fab); opacity: 0.12;"></div>

            <div style="position: relative; padding: 4.5rem 2.8rem; text-align: center;">

                <button id="listenBtn" style="background: linear-gradient(90deg, #f06292, #d81b60); color: white; border: none; padding: 1.4rem 4rem; border-radius: 999px; font-size: 1.5rem; cursor: pointer; box-shadow: 0 8px 22px rgba(240,98,146,0.45); transition: all 0.3s; margin-bottom: 4rem;">
                    <span style="font-size: 1.9rem;">🔊</span> Nghe câu hỏi
                </button>

                <div id="answerContainer" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.5rem;">
                    <!-- JS sinh đáp án đã đảo -->
                </div>

            </div>
        </div>
    </div>
</main>

<?php include '../footer.php'; ?>

<!-- POPUP Y HỆT GAME 2 -->
<div id="overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:999;"></div>
<div id="popup" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); background:rgba(255,240,245,0.98); padding:60px 40px; border-radius:30px; box-shadow:0 15px 50px rgba(255,105,180,0.5); text-align:center; z-index:1000; max-width:620px; width:90%; border:3px solid #ff8fab;">
    <h3 id="popup-title" style="color:#f06292; font-size:2.4rem; margin-bottom:25px;"></h3>
    <p id="popup-message" style="font-size:1.45rem; color:#6d4a5c; margin-bottom:40px; line-height:1.7;"></p>
    <button onclick="closePopup()" style="background:#ff8fab; color:white; padding:18px 45px; border:none; border-radius:20px; cursor:pointer; font-size:1.35rem; font-weight:600;">Tiếp tục</button>
</div>

<script>
// ==================== JAVASCRIPT - LOGIC SAO GIỐNG GAME 2 ====================
let questions = <?= json_encode($questions, JSON_UNESCAPED_UNICODE) ?>;
let currentIndex = 0;
let currentQuestion = null;
let stars = 5;
let correctCount = 0;

const els = {
    starCount: document.getElementById("star-count"),
    answerContainer: document.getElementById("answerContainer"),
    listenBtn: document.getElementById("listenBtn")
};

function loadQuestion() {
    if (questions.length === 0) return;

    currentQuestion = questions[currentIndex % questions.length];
    els.answerContainer.innerHTML = "";

    // Đảo vị trí đáp án ngẫu nhiên
    let answers = [
        currentQuestion.dapan_1,
        currentQuestion.dapan_2,
        currentQuestion.dapan_3,
        currentQuestion.dapan_4
    ];
    answers = answers.sort(() => Math.random() - 0.5);

    answers.forEach(ans => {
        const btn = document.createElement("button");
        btn.className = "answer-btn";
        btn.textContent = ans;
        btn.onclick = () => selectAnswer(ans);
        els.answerContainer.appendChild(btn);
    });
}

function speakQuestion() {
    if (!currentQuestion) return;
    const u = new SpeechSynthesisUtterance(currentQuestion.caudoc);
    u.lang = "en-US";
    u.rate = 0.9;
    u.pitch = 1.05;
    speechSynthesis.speak(u);
}

function selectAnswer(selected) {
    const isCorrect = selected === currentQuestion.dapan_dung;

    const buttons = els.answerContainer.querySelectorAll('.answer-btn');
    buttons.forEach(btn => btn.onclick = null);

    if (isCorrect) {
        correctCount++;

        if (currentIndex + 1 >= questions.length) {
            showPopup(true);   // Hoàn thành hết câu hỏi
        } else {
            currentIndex++;
            setTimeout(loadQuestion, 800);
        }
    } else {
        stars--;
        els.starCount.textContent = stars;

        if (stars <= 0) {
            showPopup(false);   // Hết sao
        } else {
            setTimeout(() => {
                buttons.forEach(btn => {
                    btn.onclick = () => selectAnswer(btn.textContent);
                });
            }, 800);
        }
    }
}

function showPopup(isWin) {
    const overlay = document.getElementById("overlay");
    const popup = document.getElementById("popup");

    let message = (stars <= 0) 
        ? `Hết sao rồi! Bạn đã thua cuộc 😢<br>Số câu đúng: <strong>${correctCount}/${questions.length}</strong>`
        : `Hoàn thành màn chơi! 🎉<br>Số câu đúng: <strong>${correctCount}/${questions.length}</strong><br>Sao còn lại: <strong>${stars} ⭐</strong>`;

    document.getElementById("popup-title").innerHTML = isWin ? "🎉 Hoàn thành!" : "😔 Hết sao rồi!";
    document.getElementById("popup-message").innerHTML = message;

    overlay.style.display = "block";
    popup.style.display = "block";

    // === LOGIC UPDATE SAO GIỐNG GAME 2 ===
    fetch('../game_4/update_sao.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `sao=${stars}&level=${<?= $level ?>}&matheloai=${<?= $theme ?>}`
    }).then(response => response.text())
      .then(data => {
          console.log("Update sao:", data);
          updateHeaderStars();
      });
}

function closePopup() {
    document.getElementById("overlay").style.display = "none";
    document.getElementById("popup").style.display = "none";
    window.location.href = '../game_4/choose-level.php?theme=<?= $theme ?>';
}

function updateHeaderStars() {
    fetch('../game_4/get_sao.php')
        .then(response => response.text())
        .then(data => {
            const headerStars = document.querySelector('.user-stars strong');
            if (headerStars) headerStars.textContent = data;
        });
}

// Khởi tạo
els.listenBtn.onclick = speakQuestion;
els.starCount.textContent = stars;
loadQuestion();
</script>

<style>
/* Bỏ hover trên game card */
.game-card, .game-card:hover {
    transform: none !important;
    transition: none !important;
}

/* Hover chỉ cho nút nghe và đáp án */
#listenBtn:hover {
    transform: scale(1.08);
    box-shadow: 0 12px 28px rgba(240,98,146,0.5) !important;
}

.answer-btn {
    background: #fff;
    border: 2px solid #ff8fab;
    color: #c2185b;
    padding: 1.4rem 1.8rem;
    font-size: 1.32rem;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.25s;
    text-align: center;
}

.answer-btn:hover { 
    background: #f06292; 
    color: white; 
    transform: scale(1.05); 
}
</style>