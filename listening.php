<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Magic Ears Quest - Demo Listening Game</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Comic+Neue:wght@400;700&display=swap');
        
        body {
            font-family: 'Comic Neue', cursive;
        }
        
        .game-container {
            background: linear-gradient(135deg, #a8e6cf, #ffd3b6);
        }
        
        .magic-star {
            animation: sparkle 1.5s infinite;
        }
        
        @keyframes sparkle {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.3); }
        }
        
        .option-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .option-card:hover {
            transform: scale(1.08) rotate(2deg);
            box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.25);
        }
        
        .correct {
            animation: correctAnim 0.6s ease;
        }
        
        @keyframes correctAnim {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-400 to-pink-400 min-h-screen py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex items-center justify-between bg-white rounded-3xl shadow-xl px-8 py-4 mb-8">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-yellow-400 rounded-2xl flex items-center justify-center text-4xl shadow-inner">🪄</div>
                <div>
                    <h1 class="text-4xl font-bold text-purple-600">Magic Ears Quest</h1>
                    <p class="text-pink-500 text-lg">Demo Listening Game cho bé 5-9 tuổi</p>
                </div>
            </div>
            
            <div class="flex items-center gap-6">
                <div class="flex items-center bg-yellow-100 text-yellow-600 rounded-2xl px-5 py-2 font-bold">
                    ⭐ <span id="star-count" class="ml-2 text-2xl">3</span>
                </div>
                <div class="px-6 py-2 bg-purple-100 text-purple-700 rounded-3xl font-bold flex items-center gap-2">
                    Level 1 • Colors & Shapes
                </div>
                <a href="#" onclick="resetGame()" 
                   class="px-6 py-3 bg-white hover:bg-gray-100 rounded-3xl font-bold text-purple-600 flex items-center gap-2 shadow">
                    🔄 Chơi lại
                </a>
            </div>
        </div>

        <!-- Game Area -->
        <div id="game-screen" class="game-container rounded-3xl shadow-2xl p-10">
            
            <!-- Character -->
            <div class="flex justify-center mb-6">
                <div class="relative">
                    <div class="text-8xl">🧚‍♀️</div>
                    <div class="absolute -top-2 -right-2 bg-yellow-300 text-yellow-700 text-xs font-bold px-3 py-1 rounded-3xl rotate-12 shadow">
                        Magic Ears
                    </div>
                </div>
            </div>

            <!-- Question -->
            <div class="text-center mb-8">
                <h2 id="question-text" class="text-3xl font-bold text-purple-800 mb-2">
                    Nghe và chọn hình đúng nhé!
                </h2>
                <p class="text-purple-600 text-xl">Click nút nghe để bắt đầu</p>
                
                <!-- Play Button -->
                <button onclick="playAudio()" 
                        class="mt-6 mx-auto flex items-center gap-4 bg-white hover:bg-yellow-200 text-purple-700 text-2xl font-bold px-10 py-5 rounded-3xl shadow-xl transition">
                    <span class="text-4xl">🔊</span>
                    NGHE LẠI
                    <span id="listen-count" class="text-sm bg-purple-100 px-3 py-1 rounded-2xl">1/3</span>
                </button>
            </div>

            <!-- Options -->
            <div id="options" class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-8">
                <!-- JS sẽ render 4 options vào đây -->
            </div>

            <!-- Feedback -->
            <div id="feedback" class="hidden mt-8 text-center text-4xl font-bold py-6 rounded-3xl"></div>

            <!-- Next Button -->
            <div id="next-btn" onclick="nextQuestion()" 
                 class="hidden mt-8 mx-auto w-fit px-12 py-6 bg-green-400 hover:bg-green-500 text-white text-3xl font-bold rounded-3xl shadow-xl cursor-pointer flex items-center gap-3">
                Tiếp tục → 
                <span class="text-5xl">🌟</span>
            </div>
        </div>

        <!-- Progress -->
        <div class="mt-8 flex justify-center gap-3">
            <div onclick="changeQuestion(0)" class="cursor-pointer w-10 h-10 flex items-center justify-center bg-white rounded-2xl text-2xl shadow">1</div>
            <div onclick="changeQuestion(1)" class="cursor-pointer w-10 h-10 flex items-center justify-center bg-white rounded-2xl text-2xl shadow">2</div>
            <div onclick="changeQuestion(2)" class="cursor-pointer w-10 h-10 flex items-center justify-center bg-white rounded-2xl text-2xl shadow">3</div>
        </div>

        <div class="text-center mt-8 text-white/70 text-sm">
            Demo bằng PHP + Tailwind + Web Speech API<br>
            Copy toàn bộ code này vào file <strong>index.php</strong> và chạy trên XAMPP / Laragon
        </div>
    </div>

    <?php
        // Phần PHP nhỏ để demo backend (có thể mở rộng sau)
        if (isset($_POST['score'])) {
            // Giả lập lưu điểm (bạn có thể kết nối database thật)
            echo "<script>console.log('Điểm đã lưu: " . htmlspecialchars($_POST['score']) . " sao');</script>";
        }
    ?>

    <script>
        // ==================== DỮ LIỆU GAME (3 câu demo) ====================
        let questions = [
            {
                id: 1,
                sentence: "Touch the big red circle!",
                slowSentence: "Touch... the... big... red... circle!",
                options: [
                    { id: "A", emoji: "🔴", label: "Big red circle", correct: true, color: "bg-red-500" },
                    { id: "B", emoji: "🔵", label: "Blue square", correct: false, color: "bg-blue-500" },
                    { id: "C", emoji: "🟢", label: "Green triangle", correct: false, color: "bg-green-500" },
                    { id: "D", emoji: "🟡", label: "Yellow star", correct: false, color: "bg-yellow-400" }
                ]
            },
            {
                id: 2,
                sentence: "The animal that says moo is the cow!",
                slowSentence: "The animal... that says... moo... is the cow!",
                options: [
                    { id: "A", emoji: "🐮", label: "Cow", correct: true, color: "bg-amber-300" },
                    { id: "B", emoji: "🐷", label: "Pig", correct: false, color: "bg-pink-400" },
                    { id: "C", emoji: "🐶", label: "Dog", correct: false, color: "bg-amber-800" },
                    { id: "D", emoji: "🐱", label: "Cat", correct: false, color: "bg-gray-300" }
                ]
            },
            {
                id: 3,
                sentence: "Point to the yellow house next to the tree!",
                slowSentence: "Point to the yellow house... next to the tree!",
                options: [
                    { id: "A", emoji: "🏠", label: "Red house", correct: false, color: "bg-red-400" },
                    { id: "B", emoji: "🌳", label: "Tree", correct: false, color: "bg-green-500" },
                    { id: "C", emoji: "🏡", label: "Yellow house", correct: true, color: "bg-yellow-300" },
                    { id: "D", emoji: "🏠", label: "Blue house", correct: false, color: "bg-blue-400" }
                ]
            }
        ]

        let currentQuestionIndex = 0
        let stars = 3
        let listenCount = 0
        let maxListen = 3

        // ==================== RENDER OPTIONS ====================
        function renderOptions() {
            const container = document.getElementById('options')
            const q = questions[currentQuestionIndex]
            
            container.innerHTML = q.options.map(opt => `
                <div onclick="selectOption('${opt.id}')" 
                     class="option-card cursor-pointer ${opt.color} text-white rounded-3xl p-6 flex flex-col items-center justify-center text-center shadow-lg">
                    <div class="text-8xl mb-3">${opt.emoji}</div>
                    <div class="font-bold text-xl">${opt.label}</div>
                    <div class="text-xs mt-2 opacity-75">(${opt.id})</div>
                </div>
            `).join('')
        }

        // ==================== PHÁT ÂM (Web Speech API - giọng Anh Mỹ chậm) ====================
        function playAudio() {
            const q = questions[currentQuestionIndex]
            
            if ('speechSynthesis' in window) {
                const utterance = new SpeechSynthesisUtterance(q.slowSentence)
                utterance.lang = 'en-US'
                utterance.rate = 0.75     // chậm cho bé nghe dễ
                utterance.pitch = 1.1
                utterance.volume = 1
                
                // Đọc lần 1 bình thường, lần 2+ thì chậm hơn nữa
                if (listenCount >= 1) utterance.rate = 0.65
                
                speechSynthesis.cancel()
                speechSynthesis.speak(utterance)
                
                listenCount++
                document.getElementById('listen-count').textContent = `${listenCount}/${maxListen}`
                
                // Nếu nghe quá 3 lần thì tự động hiện gợi ý nhỏ
                if (listenCount >= maxListen) {
                    document.getElementById('question-text').innerHTML += 
                        `<br><span class="text-sm text-purple-600">💡 Gợi ý: nghe kỹ từ màu và hình dạng</span>`
                }
            } else {
                alert("Trình duyệt của bạn không hỗ trợ đọc tiếng Anh. Hãy dùng Chrome nhé!")
            }
        }

        // ==================== CHỌN ĐÁP ÁN ====================
        function selectOption(selectedId) {
            const q = questions[currentQuestionIndex]
            const correctOption = q.options.find(opt => opt.correct)
            
            // Tắt click tất cả option
            document.querySelectorAll('.option-card').forEach(card => {
                card.style.pointerEvents = 'none'
            })
            
            const feedback = document.getElementById('feedback')
            
            if (selectedId === correctOption.id) {
                // ĐÚNG
                stars++
                feedback.innerHTML = `
                    <div class="correct bg-green-400 text-white rounded-3xl py-8 flex items-center justify-center gap-6 text-5xl">
                        🎉 Tuyệt vời! You are amazing! 
                        <span class="text-6xl">🌟</span>
                    </div>`
                feedback.classList.remove('hidden')
                
                // Lưu điểm qua PHP (demo backend)
                saveScoreToPHP()
                
                document.getElementById('next-btn').classList.remove('hidden')
            } else {
                // SAI
                feedback.innerHTML = `
                    <div class="bg-red-400 text-white rounded-3xl py-8 flex items-center justify-center gap-4 text-4xl">
                        😢 Sai rồi bé ơi... 
                        <span class="text-5xl">🔄</span>
                    </div>`
                feedback.classList.remove('hidden')
                
                // Tự động hiện lại đáp án đúng sau 1.5s
                setTimeout(() => {
                    const correctCard = Array.from(document.querySelectorAll('.option-card'))
                        .find(card => card.textContent.includes(correctOption.label))
                    if (correctCard) correctCard.style.boxShadow = '0 0 0 8px #22c55e'
                }, 1500)
                
                document.getElementById('next-btn').classList.remove('hidden')
            }
            
            document.getElementById('star-count').textContent = stars
        }

        // ==================== LƯU ĐIỂM QUA PHP (demo) ====================
        function saveScoreToPHP() {
            const formData = new FormData()
            formData.append('score', stars)
            
            fetch('index.php', {
                method: 'POST',
                body: formData
            })
            .then(() => console.log('✅ Điểm đã được gửi lên PHP'))
        }

        // ==================== CHUYỂN CÂU HỎI ====================
        function nextQuestion() {
            currentQuestionIndex = (currentQuestionIndex + 1) % questions.length
            listenCount = 0
            
            document.getElementById('feedback').classList.add('hidden')
            document.getElementById('next-btn').classList.add('hidden')
            document.getElementById('listen-count').textContent = `0/${maxListen}`
            
            // Reset question text
            document.getElementById('question-text').innerHTML = `
                Nghe và chọn hình đúng nhé!
            `
            
            renderOptions()
        }

        function changeQuestion(index) {
            currentQuestionIndex = index
            listenCount = 0
            document.getElementById('feedback').classList.add('hidden')
            document.getElementById('next-btn').classList.add('hidden')
            renderOptions()
        }

        function resetGame() {
            currentQuestionIndex = 0
            stars = 3
            listenCount = 0
            document.getElementById('star-count').textContent = stars
            document.getElementById('feedback').classList.add('hidden')
            document.getElementById('next-btn').classList.add('hidden')
            renderOptions()
        }

        // ==================== KHỞI CHẠY GAME ====================
        window.onload = function() {
            renderOptions()
            console.log('%c🎮 Magic Ears Quest Demo đã sẵn sàng!', 'color:#a855f7; font-size:18px; font-weight:bold')
        }
    </script>
</body>
</html>