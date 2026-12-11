<?php
session_start();

// ===========================================================================
// 1. DAFTAR TARGET OBJEK GAME (Kata kunci AI & Label Bahasa Indonesia)
// ===========================================================================
$daftar_target = [
    'cat'                => 'Kucing',
    'dog'                => 'Anjing',
    'banana'             => 'Pisang',
    'sports car'         => 'Mobil Balap / Mobil',
    'coffee mug'         => 'Cangkir Kopi',
    'laptop'             => 'Laptop / Komputer',
    'acoustic guitar'    => 'Gitar',
    'cellular telephone' => 'Handphone / HP',
    'water bottle'       => 'Botol Minum',
    'backpack'           => 'Tas Ransel',
    'bicycle'            => 'Sepeda',
    'umbrella'           => 'Payung',
    'sneakers'           => 'Sepatu Olahraga',
    'baseball'           => 'Bola Baseball',
    'soccer ball'        => 'Bola Sepak',
    'potted plant'       => 'Tanaman Hias',
    'wine bottle'        => 'Botol Anggur',
    'book'               => 'Buku',
];

// Logika Acak Target: Jika tombol "Ganti Misi" diklik ATAU target belum ada di session
if (isset($_GET['reset']) || !isset($_SESSION['target_key'])) {
    $random_key = array_rand($daftar_target);
    $_SESSION['target_key']   = $random_key;
    $_SESSION['target_label'] = $daftar_target[$random_key];

    // Redirect sederhana untuk membersihkan query string ?reset=1
    if (isset($_GET['reset'])) {
        header("Location: index.php");
        exit;
    }
}

$target_key   = $_SESSION['target_key'];   // Keyword Bahasa Inggris untuk AI
$target_label = $_SESSION['target_label']; // Label Tampilan Bahasa Indonesia

$message = "";
$status = "";

// ===========================================================================
// 2. LOGIKA VALIDASI GAME PADA BACKEND PHP
// ===========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ai_label'])) {
    $detected_label = strtolower(trim($_POST['ai_label']));
    $confidence = isset($_POST['ai_confidence']) ? $_POST['ai_confidence'] : '0';

    if (!empty($detected_label)) {
        // Pengecekan kecocokan keyword target pada hasil AI
        if (stripos($detected_label, $target_key) !== false || stripos($detected_label, explode(' ', $target_key)[0]) !== false) {
            $status = "success";
            $message = "🎉 BERHASIL! AI mendeteksi " . strtoupper($detected_label) . " dengan keyakinan " . $confidence . "%!";

            // Otomatis acak target baru untuk ronde berikutnya setelah berhasil
            $random_key = array_rand($daftar_target);
            $_SESSION['target_key']   = $random_key;
            $_SESSION['target_label'] = $daftar_target[$random_key];
        } else {
            $status = "danger";
            $message = "❌ SALAH! Gambar terdeteksi sebagai '" . strtoupper($detected_label) . "', padahal targetnya adalah " . strtoupper($target_label) . ". Coba lagi!";
        }
    } else {
        $status = "warning";
        $message = "AI tidak menemukan objek yang dikenali pada gambar.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game AI Vision Multi-Target - PHP & TF.js</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@1/css/pico.min.css">

    <!-- Pustaka AI TensorFlow.js & MobileNet -->
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/mobilenet"></script>

    <style>

        body { padding: 10rem 20rem; max-width: 100%; margin: auto; height: 100vh; background: #000000; color:white; }
        .target-box { background: #830000; padding: 20px; border-radius: 8px; text-align: center; margin-bottom: 20px; border-top: 4px solid #FF0000; }
        #preview { max-height: 250px; display: none; margin: 15px auto; border-radius: 8px; }
        .result-card { padding: 15px; border-radius: 8px; margin-top: 15px; text-align: center; }
        .success { background-color: #14532d; color: #f0fdf4; }
        .danger { background-color: #7f1d1d; color: #fef2f2; }
        .warning { background-color: #713f12; color: #fefce8; }
        #loading_status { font-weight: bold; color: #eab308; display: none; }
        .btn-reset { background-color: #000000; border: none; padding: 6px 12px; font-size: 0.85em; width: auto; margin-top: 10px; display: inline-block; color:white; }
    </style>
</head>
<body>
<a id="museum-back-btn" href="../api/index.php" style="position: fixed !important; top: 16px !important; left: 16px !important; z-index: 99999 !important; background: #191816 !important; color: #F3EFE6 !important; border: 1px solid #8C6A3F !important; padding: 8px 14px !important; font-family: 'Plus Jakarta Sans', sans-serif !important; font-size: 12px !important; letter-spacing: 0.08em !important; text-decoration: none !important; line-height: 1 !important; border-radius: 2px !important; display: inline-block !important;">← Gallery</a>

    <main class="container">
        <h2>🎮 Game Vision AI Multi-Target</h2>
        <p><small>Praktikum Minggu ke-5: Client-Side AI + PHP State Management</small></p>

        <!-- Box Target Misi Acak -->
        <div class="target-box">
            <h3 style="margin-bottom: 5px;">Misi Saat Ini:</h3>
            <p style="font-size: 1.5em; font-weight: bold; margin-bottom: 5px;">
                🚀 <?php echo strtoupper($target_label); ?>
            </p>
            <p><small>(Keyword AI: <code><?php echo $target_key; ?></code>)</small></p>

            <a href="index.php?reset=1" class="btn-reset">🔀 Ganti Misi Acak</a>
        </div>

        <!-- Form Upload -->
        <form id="game_form" action="" method="POST">
            <label for="image_input">Unggah Foto Objek Target:</label>
            <input type="file" id="image_input" accept="image/*" onchange="processImage(event)" required>

            <img id="preview" src="#" alt="Preview">

            <p id="loading_status">⏳ AI sedang membaca gambar...</p>

            <input type="hidden" name="ai_label" id="ai_label">
            <input type="hidden" name="ai_confidence" id="ai_confidence">

            <button type="submit" id="submit_btn" style="background-color: #BC0202; border: none;">Periksa dengan AI 🚀</button>
        </form>

        <!-- Alert Hasil -->
        <?php if (!empty($message)): ?>
            <div class="result-card <?php echo $status; ?>">
                <h4>Hasil Evaluasi:</h4>
                <p><?php echo $message; ?></p>
            </div>
        <?php endif; ?>
    </main>

    <script>
        let model = null;

        async function loadModel() {
            model = await mobilenet.load();
            console.log("Model AI MobileNet Siap!");
        }
        loadModel();

        async function processImage(event) {
            const file = event.target.files[0];
            if (!file) return;

            const preview = document.getElementById('preview');
            const loading = document.getElementById('loading_status');
            const submitBtn = document.getElementById('submit_btn');

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';

            if (!model) {
                alert("Model AI masih dimuat, mohon tunggu sebentar...");
                return;
            }

            loading.style.display = 'block';
            submitBtn.disabled = true;

            preview.onload = async () => {
                const predictions = await model.classify(preview);
                loading.style.display = 'none';

                if (predictions.length > 0) {
                    const topPrediction = predictions[0];
                    document.getElementById('ai_label').value = topPrediction.className;
                    document.getElementById('ai_confidence').value = Math.round(topPrediction.probability * 100);

                    submitBtn.disabled = false;
                }
            };
        }
    </script>
</body>
</html>