<?php 
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../dangnhap.php");
    exit;
}

include '../header.php'; 
include 'db_connect.php'; 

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

// Lấy tất cả câu của level này
$allSentences = [];
$stmt = $conn->prepare("SELECT id, caudoc FROM chitietcau WHERE level = ? AND matheloai = ? ORDER BY id");
$stmt->bind_param("ii", $level, $theme);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $allSentences[] = $row;
}
$stmt->close();

$totalSentences = count($allSentences);

// Lấy tổng sao hiện tại (không hiển thị)
$current_stars = 0;
if (!empty($_SESSION['email'])) {
    $email = $_SESSION['email'];
    $stmt = $conn->prepare("SELECT ngoisao FROM dangki WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) $current_stars = (int)$row['ngoisao'];
    $stmt->close();
}
$conn->close();
?>

<main style="min-height: calc(100vh - 220px); padding: 1.5rem 0 6rem;">
    <div class="container" style="max-width: 860px; margin: 0 auto;">
        <h1 style="font-family: 'Orbitron', sans-serif; text-align: center; color: #c2185b; margin: 2.8rem 0 1rem; font-size: 2.6rem;">
            🎤 Luyện Nói Tiếng Anh với AI
            <div style="font-size: 1.6rem; color: #d81b60; margin-top: 0.5rem;">
                <?= htmlspecialchars($theme_name) ?> — Level <?= $level ?>
            </div>
        </h1>

        <p style="text-align: center; color: #880e4f; font-size: 1.3rem; margin-bottom: 2rem;">
            Nói theo câu mẫu – AI chấm điểm ngay lập tức!<br>
            Đọc lại đến khi đạt 5 sao hoặc chuyển sang câu mới.
        </p>

        <div class="game-card" style="background: #fff; border-radius: 1.8rem; box-shadow: 0 16px 48px rgba(240,98,146,0.2); border: 2px solid #ff8fab; position: relative; overflow: hidden; min-height: 550px;">
            <div style="position: absolute; inset: 0; background: linear-gradient(135deg, #ffebee, #ffcdd2, #ff8fab); opacity: 0.12;"></div>

            <div style="position: relative; padding: 4rem 2.5rem; text-align: center;">

                <!-- Câu mẫu -->
                <div id="promptSentence" style="font-size: 2.1rem; font-weight: 700; color: #c2185b; min-height: 160px; line-height: 1.5; margin: 1rem 0 2.5rem;">
                    Đang tải câu mẫu...
                </div>

                <!-- Chỉ còn 2 nút chính -->
                <div style="display: flex; justify-content: center; gap: 1.5rem; flex-wrap: wrap; margin-bottom: 3rem;">
                    <button id="readBtn" style="background: #ffb6c1; color: #c2185b; border: 2px solid #ff8fab; padding: 1rem 2.6rem; border-radius: 999px; font-size: 1.3rem; cursor: pointer; display: inline-flex; align-items: center; gap: 0.8rem; box-shadow: 0 4px 12px rgba(240,98,146,0.25); transition: all 0.25s;">
                        <span style="font-size: 1.6rem;">🔊</span> Nghe mẫu trước
                    </button>

                    <button id="startBtn" style="background: linear-gradient(90deg, #f06292, #d81b60); color: white; border: none; padding: 1rem 2.8rem; font-size: 1.3rem; border-radius: 999px; cursor: pointer; box-shadow: 0 6px 16px rgba(240,98,146,0.45); transition: all 0.3s;">
                        🎤 Bắt đầu đọc theo
                    </button>
                </div>

                <!-- Nút dừng ghi âm -->
                <button id="stopBtn" style="display: none; background: linear-gradient(90deg, #ef5350, #d32f2f); color: white; border: none; padding: 1rem 2.8rem; font-size: 1.3rem; border-radius: 999px; cursor: pointer; box-shadow: 0 6px 16px rgba(239,83,80,0.45); transition: all 0.3s;">
                    Dừng ghi âm
                </button>

            </div>
        </div>
    </div>
</main>

<?php include '../footer.php'; ?>

<!-- POPUP KẾT QUẢ -->
<div id="resultPopup" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.65); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:#fff; border-radius:1.8rem; padding:2.8rem; max-width:520px; width:92%; box-shadow:0 12px 48px rgba(240,98,146,0.5); position:relative; text-align:center; border:2px solid #ff8fab;">
        <button onclick="document.getElementById('resultPopup').style.display='none'" style="position:absolute; top:1.2rem; right:1.5rem; background:none; border:none; font-size:2.5rem; color:#c2185b; cursor:pointer; line-height:1;">×</button>
        
        <h2 style="color:#c2185b; margin:0 0 1.8rem; font-size:2rem;">Kết quả phát âm</h2>
        
        <div style="margin-bottom:1.8rem;">
            <strong style="display:block; font-size:1.3rem; color:#4e342e; margin-bottom:0.6rem;">Câu bạn nói:</strong>
            <p id="popupSpeech" style="font-size:1.45rem; color:#374151; margin:0; font-style:italic;"></p>
        </div>
        
        <div style="margin-bottom:1.8rem;">
            <strong style="display:block; font-size:1.3rem; color:#4e342e; margin-bottom:0.6rem;">Điểm phát âm:</strong>
            <p id="popupAccuracy" style="font-size:3.2rem; font-weight:900; color:#c2185b; margin:0.5rem 0;"></p>
        </div>
        
        <p id="popupFeedback" style="font-size:1.65rem; color:#880e4f; line-height:1.6; margin:1rem 0 2rem;"></p>
        
        <div style="margin-top:2rem; display:flex; justify-content:center; gap:1.5rem; flex-wrap:wrap;">
            <button id="popupRetryBtn" style="background:#ffe082; color:#c2185b; border:2px solid #ff8fab; padding:1rem 2.5rem; font-size:1.3rem; border-radius:999px; cursor:pointer; box-shadow:0 5px 15px rgba(240,98,146,0.4); transition:all 0.25s;">
                Đọc lại câu này
            </button>
            <button id="popupNextBtn" style="background:#f06292; color:white; border:none; padding:1rem 2.5rem; font-size:1.3rem; border-radius:999px; cursor:pointer; box-shadow:0 5px 15px rgba(240,98,146,0.4); transition:all 0.25s;">
                Câu tiếp theo
            </button>
        </div>
    </div>
</div>

<!-- CSS -->
<style>
/* Hover chỉ cho button */
#readBtn:hover,
#startBtn:hover,
#stopBtn:hover,
#popupRetryBtn:hover,
#popupNextBtn:hover {
    transform: scale(1.08);
    box-shadow: 0 12px 28px rgba(240,98,146,0.5) !important;
}

/* Game card cố định */
.game-card,
.game-card:hover {
    transform: none !important;
    transition: none !important;
    box-shadow: 0 16px 48px rgba(240,98,146,0.2) !important;
}

/* Popup */
#resultPopup {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.65);
    z-index: 9999;
    justify-content: center;
    align-items: center;
}

#resultPopup > div {
    background: #fff;
    border-radius: 1.8rem;
    padding: 2.8rem;
    max-width: 520px;
    width: 92%;
    box-shadow: 0 12px 48px rgba(240,98,146,0.5);
    position: relative;
    text-align: center;
    border: 2px solid #ff8fab;
}

#resultPopup button.close {
    position: absolute;
    top: 1.2rem;
    right: 1.5rem;
    background: none;
    border: none;
    font-size: 2.5rem;
    color: #c2185b;
    cursor: pointer;
    line-height: 1;
}

#resultPopup h2 {
    color: #c2185b;
    margin: 0 0 1.8rem;
    font-size: 2rem;
}

#resultPopup strong {
    display: block;
    font-size: 1.3rem;
    color: #4e342e;
    margin-bottom: 0.6rem;
}

#popupSpeech {
    font-size: 1.45rem;
    color: #374151;
    margin: 0;
    font-style: italic;
}

#popupAccuracy {
    font-size: 3.2rem;
    font-weight: 900;
    color: #c2185b;
    margin: 0.5rem 0;
}

#popupFeedback {
    font-size: 1.65rem;
    color: #880e4f;
    line-height: 1.6;
    margin: 1rem 0 2rem;
}

#resultPopup button.action {
    background: #f06292;
    color: white;
    border: none;
    padding: 1.1rem 3rem;
    font-size: 1.35rem;
    border-radius: 999px;
    cursor: pointer;
    box-shadow: 0 5px 15px rgba(240,98,146,0.4);
    transition: all 0.25s;
}

#resultPopup button.action:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(240,98,146,0.55);
}
</style>

<script>
// ==================== JAVASCRIPT ====================
const themeId      = <?= $theme ?>;
const levelId      = <?= $level ?>;
let allSentences   = <?= json_encode($allSentences, JSON_UNESCAPED_UNICODE) ?>;
let currentIndex   = 0;
let currentSentence = "";
let stars = <?= $current_stars ?>;

const els = {
    prompt:   document.getElementById("promptSentence"),
    readBtn:  document.getElementById("readBtn"),
    startBtn: document.getElementById("startBtn"),
    stopBtn:  document.getElementById("stopBtn")
};

let recognition = null;

// Tự động cập nhật sao realtime
function updateStarsDisplay() {
    fetch('get_sao.php')
        .then(response => response.json())
        .then(data => {
            stars = data.ngoisao || 0;
            console.log("Sao cập nhật realtime: " + stars);
        })
        .catch(error => console.error('Lỗi cập nhật sao:', error));
}

function initRecognition() {
    const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!SR) {
        alert("Trình duyệt không hỗ trợ nhận diện giọng nói. Hãy dùng Chrome/Edge mới nhất.");
        return false;
    }

    recognition = new SR();
    recognition.lang = "en-US";
    recognition.interimResults = false;
    recognition.maxAlternatives = 1;

    recognition.onresult = e => {
        const text = e.results[0][0].transcript.trim();

        const clean = s => s.toLowerCase().replace(/[^\w\s]/g, '');
        let score = (clean(text) === clean(currentSentence)) ? 100 :
                    Math.round((clean(text).split(/\s+/).filter(w => clean(currentSentence).split(/\s+/).includes(w)).length / clean(currentSentence).split(/\s+/).length) * 100);

        let starsAdd = 0, msg = "";
        if (score >= 95) { starsAdd = 5; msg = "Hoàn hảo tuyệt đối! 🌸🌸🌸🌸🌸"; }
        else if (score >= 80) { starsAdd = 4; msg = "Rất xuất sắc! 🌸🌸🌸🌸"; }
        else if (score >= 65) { starsAdd = 3; msg = "Khá tốt lắm! 🌸🌸🌸"; }
        else if (score >= 45) { starsAdd = 2; msg = "Đang tiến bộ rõ! 🌸🌸"; }
        else if (score >= 25) { starsAdd = 1; msg = "Cố lên nhé! 🌸"; }
        else { msg = "Đừng lo, lần sau sẽ tốt hơn nhiều 💕"; }

        document.getElementById('popupSpeech').textContent = text || "(không nhận diện được)";
        document.getElementById('popupAccuracy').textContent = score + "%";
        document.getElementById('popupFeedback').textContent = msg;

        document.getElementById('resultPopup').style.display = 'flex';

        if (starsAdd > 0) {
            fetch("update_sao.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `sao=${starsAdd}&level=${levelId}&matheloai=${themeId}`
            }).then(r => r.text()).then(txt => {
                if (txt.trim() === "OK") {
                    updateStarsDisplay(); // Tự động cập nhật sao
                }
            }).catch(console.error);
        }

        els.startBtn.style.display = "inline-block";
        els.stopBtn.style.display = "none";
    };

    recognition.onerror = () => {
        document.getElementById('popupFeedback').textContent = "Có lỗi khi ghi âm. Hãy thử lại nhé!";
        document.getElementById('resultPopup').style.display = 'flex';
        els.startBtn.style.display = "inline-block";
        els.stopBtn.style.display = "none";
    };

    recognition.onend = () => {
        els.startBtn.style.display = "inline-block";
        els.stopBtn.style.display = "none";
    };

    return true;
}

function speakSample() {
    if (!currentSentence || !('speechSynthesis' in window)) return;
    const u = new SpeechSynthesisUtterance(currentSentence);
    u.lang = "en-US";
    u.rate = 0.92;
    u.pitch = 1.05;
    speechSynthesis.speak(u);
}

function loadSentence(index) {
    if (allSentences.length === 0) {
        els.prompt.textContent = "Chưa có câu nào trong level này.";
        return;
    }
    currentIndex = index % allSentences.length;
    currentSentence = allSentences[currentIndex].caudoc;
    els.prompt.textContent = currentSentence;
}

els.readBtn.onclick = speakSample;

els.startBtn.onclick = () => {
    if (!recognition && !initRecognition()) return;
    loadSentence(currentIndex);

    document.getElementById('popupSpeech').textContent = "";
    document.getElementById('popupAccuracy').textContent = "";
    document.getElementById('popupFeedback').textContent = "";
    document.getElementById('resultPopup').style.display = 'none';

    els.startBtn.style.display = "none";
    els.stopBtn.style.display = "inline-block";
    recognition.start();
};

els.stopBtn.onclick = () => recognition?.stop();

// Nút trong popup: Đọc lại
document.getElementById('popupRetryBtn').onclick = () => {
    document.getElementById('resultPopup').style.display = 'none';
    els.startBtn.click(); // gọi lại bắt đầu đọc theo câu hiện tại
};

// Nút trong popup: Câu tiếp theo
document.getElementById('popupNextBtn').onclick = () => {
    currentIndex++;
    loadSentence(currentIndex);
    document.getElementById('resultPopup').style.display = 'none';
};

// Load câu đầu tiên
loadSentence(0);
</script>