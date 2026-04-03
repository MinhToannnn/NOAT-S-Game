<?php include 'header.php'; ?>  <!-- header đã có BASE_URL động -->

<main>
    <div class="container">
        <div class="games-grid">

            <div class="game-card" onclick="location.href='<?php echo BASE_URL; ?>game_4/choose-theme.php'">
                <div class="card-bg"></div>
                <div class="card-content">
                    <div class="card-info">
                        <div class="skill-icon">🎧</div>
                        <h2 class="skill-name">LISTENING</h2>
                        <p class="skill-desc">
                            Nghe và chọn đáp án đúng, luyện tai nghe tiếng Anh chuẩn bản xứ qua các cấp độ thú vị.
                        </p>
                    </div>
                    <button class="start-btn">Chơi ngay →</button>
                </div>
            </div>

            <div class="game-card" onclick="location.href='<?php echo BASE_URL; ?>game_2/choose-theme.php'">
                <div class="card-bg"></div>
                <div class="card-content">
                    <div class="card-info">
                        <div class="skill-icon">📖</div>
                        <h2 class="skill-name">READING</h2>
                        <p class="skill-desc">
                            Đọc hiểu nhanh, tìm từ khóa, ghép nghĩa – biến việc đọc thành cuộc phiêu lưu điểm số.
                        </p>
                    </div>
                    <button class="start-btn">Chơi ngay →</button>
                </div>
            </div>

            <div class="game-card" onclick="location.href='<?php echo BASE_URL; ?>game_1/choose-theme.php'">
                <div class="card-bg"></div>
                <div class="card-content">
                    <div class="card-info">
                        <div class="skill-icon">✍️</div>
                        <h2 class="skill-name">WRITING</h2>
                        <p class="skill-desc">
                            Sắp xếp câu, điền từ, viết lại câu – luyện viết mà không thấy nhàm chán.
                        </p>
                    </div>
                    <button class="start-btn">Chơi ngay →</button>
                </div>
            </div>

            <div class="game-card" onclick="location.href='<?php echo BASE_URL; ?>game_3/choose-theme.php'">
                <div class="card-bg"></div>
                <div class="card-content">
                    <div class="card-info">
                        <div class="skill-icon">🎤</div>
                        <h2 class="skill-name">SPEAKING</h2>
                        <p class="skill-desc">
                            Nói theo câu mẫu, phát âm, trả lời câu hỏi.
                        </p>
                    </div>
                    <button class="start-btn">Chơi ngay →</button>
                </div>
            </div>

        </div>
    </div>
</main>

<?php include 'footer.php'; ?>