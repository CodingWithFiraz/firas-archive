<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curatorial Trivia — Sjarif Museum Archive</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F3EFE6;
            color: #1F1C18;
        }
        .font-serif-museum {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }
        /* Tekstur dinding plester museum kuno */
        .wall-texture {
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.04'/%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-[#F3EFE6] wall-texture min-h-screen flex flex-col items-center justify-center p-4 md:p-8 relative selection:bg-[#8C6A3F] selection:text-[#F3EFE6]">

    <!-- Tombol Back Pojok Kiri Atas (Terhubung ke Halaman Galeri Utama) -->
    <a id="museum-back-btn" href="../api/index.php"
       class="fixed top-4 left-4 z-[99999] inline-flex items-center gap-2 bg-[#191816] text-[#F3EFE6] border border-[#8C6A3F] px-4 py-2 text-[11px] uppercase tracking-[0.18em] font-medium hover:bg-[#8C6A3F] hover:text-[#191816] transition-colors duration-200 shadow-sm">
        <span>←</span>
        <span>Back to Gallery</span>
    </a>

    <!-- Bingkai Utama Pameran Trivia -->
    <main class="w-full max-w-2xl mt-12 md:mt-6 bg-[#FAF7F0] border border-[#D6CEC0] shadow-[0_12px_36px_-12px_rgba(25,24,22,0.12)] relative">
        
        <!-- Garis Dekoratif Bingkai Dalam -->
        <div class="border-b border-[#D6CEC0] bg-[#191816] text-[#F3EFE6] px-6 md:px-10 py-5 flex flex-wrap justify-between items-center gap-4">
            <div>
                <p class="text-[10px] uppercase tracking-[0.25em] text-[#C5A472] mb-1">
                    Room IV — Interactive Archive
                </p>
                <h1 class="font-serif-museum text-2xl md:text-3xl tracking-wide font-semibold text-[#F3EFE6]">
                    CURATORIAL TRIVIA
                </h1>
            </div>
            <div id="score-board" class="text-[11px] uppercase tracking-[0.18em] font-medium border border-[#8C6A3F] bg-[#24221F] text-[#E6D5B8] px-3.5 py-1.5 hidden">
                Poin Kurasi: <span id="score" class="font-semibold text-white">0</span>
            </div>
        </div>

        <div class="p-6 md:p-10">
            <!-- Tampilan Loading (Saat Ambil Soal dari Internet) -->
            <div id="loading-screen" class="text-center py-16">
                <div class="inline-block animate-spin rounded-full h-10 w-10 border-2 border-[#8C6A3F] border-t-transparent"></div>
                <p class="mt-5 font-serif-museum italic text-xl text-[#1F1C18]">
                    Mengambil arsip pertanyaan dari katalog...
                </p>
                <p class="mt-1 text-[11px] uppercase tracking-[0.2em] text-[#5E584F]">
                    Mohon tunggu sejenak
                </p>
            </div>

            <!-- Area Kotak Pertanyaan -->
            <div id="quiz-screen" class="hidden">
                <!-- Metadata Nomor & Kategori -->
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 text-[11px] font-medium text-[#5E584F] pb-4 mb-6 border-b border-[#D6CEC0] uppercase tracking-[0.16em]">
                    <span id="question-category" class="text-[#8C6A3F]">Kategori</span>
                    <span>Koleksi <span id="current-question-num" class="text-[#1F1C18] font-semibold">1</span> dari 10</span>
                </div>

                <!-- Teks Pertanyaan -->
                <h2 id="question-text" class="font-serif-museum text-2xl md:text-[28px] leading-snug font-semibold mb-8 text-[#1F1C18] min-h-[72px]">
                    Pertanyaan akan muncul di sini...
                </h2>

                <!-- Pilihan Jawaban -->
                <div id="answer-buttons" class="grid grid-cols-1 gap-3.5">
                    <!-- Tombol jawaban digenerate otomatis oleh JS -->
                </div>
            </div>

            <!-- Tampilan Selesai (Skor Akhir) -->
            <div id="result-screen" class="hidden text-center py-8">
                <p class="text-[10px] uppercase tracking-[0.25em] text-[#8C6A3F] mb-2">
                    Evaluasi Selesai
                </p>
                <h2 class="font-serif-museum text-3xl md:text-4xl font-semibold text-[#1F1C18] mb-2">
                    Hasil Kurasi Pengetahuan
                </h2>
                <p class="text-xs text-[#5E584F] mb-8">
                    Terima kasih telah berpartisipasi dalam ruang uji interaktif ini.
                </p>

                <div class="bg-[#EAE3D5] border border-[#D6CEC0] p-8 mb-8 block w-full relative">
                    <p class="text-[10px] text-[#5E584F] uppercase tracking-[0.22em]">
                        Perolehan Skor Akhir
                    </p>
                    <p id="final-score" class="font-serif-museum text-5xl font-bold text-[#1F1C18] mt-2">
                        0 / 10
                    </p>
                </div>

                <button onclick="fetchQuestions()" class="w-full bg-[#191816] hover:bg-[#8C6A3F] text-[#F3EFE6] hover:text-[#191816] border border-[#191816] hover:border-[#8C6A3F] text-xs uppercase tracking-[0.2em] font-semibold py-4 px-6 transition-colors duration-200 cursor-pointer">
                    Mulai Ulang Sesi
                </button>
            </div>
        </div>

        <!-- Footer Kecil Bingkai -->
        <div class="border-t border-[#D6CEC0] px-6 md:px-10 py-3 bg-[#F3EFE6]/60 flex justify-between items-center text-[10px] uppercase tracking-[0.18em] text-[#5E584F]">
            <span>Open Trivia Archive</span>
            <span>Exhibition Module</span>
        </div>
    </main>

    <script>
        const loadingScreen = document.getElementById('loading-screen');
        const quizScreen = document.getElementById('quiz-screen');
        const resultScreen = document.getElementById('result-screen');
        const scoreBoard = document.getElementById('score-board');

        const questionText = document.getElementById('question-text');
        const answerButtons = document.getElementById('answer-buttons');
        const currentQuestionNum = document.getElementById('current-question-num');
        const scoreDisplay = document.getElementById('score');
        const finalScore = document.getElementById('final-score');
        const questionCategory = document.getElementById('question-category');

        let questions = [];
        let currentQuestionIndex = 0;
        let score = 0;
        let isAnswered = false;

        // Fungsi mengambil soal acak dari API Open Trivia DB
        async function fetchQuestions() {
            loadingScreen.classList.remove('hidden');
            quizScreen.classList.add('hidden');
            resultScreen.classList.add('hidden');
            scoreBoard.classList.add('hidden');

            currentQuestionIndex = 0;
            score = 0;
            scoreDisplay.textContent = score;

            try {
                // Mengambil 10 soal pilihan ganda acak dari berbagai kategori
                const response = await fetch('https://opentdb.com/api.php?amount=10&type=multiple');
                const data = await response.json();

                if (data.results && data.results.length > 0) {
                    questions = data.results;
                    loadingScreen.classList.add('hidden');
                    quizScreen.classList.remove('hidden');
                    scoreBoard.classList.remove('hidden');
                    showQuestion();
                } else {
                    alert('Gagal memuat soal. Coba beberapa saat lagi.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan koneksi internet.');
            }
        }

        // Menampilkan soal ke layar
        function showQuestion() {
            isAnswered = false;
            resetState();

            let currentQuestion = questions[currentQuestionIndex];
            currentQuestionNum.textContent = currentQuestionIndex + 1;
            questionCategory.textContent = decodeHTML(currentQuestion.category);
            questionText.innerHTML = decodeHTML(currentQuestion.question);

            // Gabungkan jawaban benar dan salah, lalu acak posisinya
            let answers = [...currentQuestion.incorrect_answers, currentQuestion.correct_answer];
            answers.sort(() => Math.random() - 0.5);

            const optionLetters = ['A', 'B', 'C', 'D'];

            answers.forEach((answer, index) => {
                const button = document.createElement('button');
                button.innerHTML = `<span class="inline-block w-6 text-[11px] uppercase tracking-widest text-[#8C6A3F] font-semibold mr-2">${optionLetters[index]}.</span> ${decodeHTML(answer)}`;
                button.classList.add(
                    'w-full', 'text-left', 'px-5', 'py-4', 'border', 'border-[#D6CEC0]',
                    'hover:border-[#8C6A3F]', 'hover:bg-[#EAE3D5]', 'text-[#1F1C18]', 'text-sm', 'font-medium',
                    'transition-colors', 'duration-150', 'cursor-pointer', 'bg-[#F3EFE6]/50'
                );

                if (answer === currentQuestion.correct_answer) {
                    button.dataset.correct = "true";
                }

                button.addEventListener('click', selectAnswer);
                answerButtons.appendChild(button);
            });
        }

        // Reset tombol pilihan sebelumnya
        function resetState() {
            while (answerButtons.firstChild) {
                answerButtons.removeChild(answerButtons.firstChild);
            }
        }

        // Logika saat pengguna memilih jawaban
        function selectAnswer(e) {
            if (isAnswered) return; // Mencegah klik ganda
            isAnswered = true;

            const selectedButton = e.currentTarget;
            const correct = selectedButton.dataset.correct === "true";

            if (correct) {
                score += 10;
                scoreDisplay.textContent = score;
                selectedButton.classList.remove('bg-[#F3EFE6]/50', 'border-[#D6CEC0]', 'hover:border-[#8C6A3F]', 'hover:bg-[#EAE3D5]');
                selectedButton.classList.add('bg-[#DCE5D8]', 'border-[#4A6B46]', 'text-[#1E331C]');
            } else {
                selectedButton.classList.remove('bg-[#F3EFE6]/50', 'border-[#D6CEC0]', 'hover:border-[#8C6A3F]', 'hover:bg-[#EAE3D5]');
                selectedButton.classList.add('bg-[#EBD8D4]', 'border-[#8F3D32]', 'text-[#4A1C16]');
            }

            // Tunjukkan mana jawaban yang benar jika salah memilih
            Array.from(answerButtons.children).forEach(button => {
                if (button.dataset.correct === "true") {
                    button.classList.remove('bg-[#F3EFE6]/50', 'border-[#D6CEC0]', 'hover:border-[#8C6A3F]', 'hover:bg-[#EAE3D5]');
                    button.classList.add('bg-[#DCE5D8]', 'border-[#4A6B46]', 'text-[#1E331C]');
                }
                button.disabled = true;
            });

            // Lanjut ke soal berikutnya atau tampilkan hasil setelah 1.5 detik
            setTimeout(() => {
                currentQuestionIndex++;
                if (currentQuestionIndex < questions.length) {
                    showQuestion();
                } else {
                    showResult();
                }
            }, 1500);
        }

        // Tampilkan layar hasil akhir
        function showResult() {
            quizScreen.classList.add('hidden');
            scoreBoard.classList.add('hidden');
            resultScreen.classList.remove('hidden');
            finalScore.textContent = `${score / 10} / ${questions.length}`;
        }

        // Helper untuk membersihkan format teks HTML khusus dari API (seperti &quot; atau &#039;)
        function decodeHTML(html) {
            const txt = document.createElement('textarea');
            txt.innerHTML = html;
            txt.value = txt.value.replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>');
            return txt.value;
        }

        // Jalankan game pertama kali saat halaman dimuat
        fetchQuestions();
    </script>
</body>
</html>