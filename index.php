<?php 
session_start();
$questions = [
    "suka_pedas" => "Apakah Anda suka makanan pedas?",
    "suka_gurih" => "Apakah Anda suka makanan gurih/bersantan?",
    "suka_asam" => "Apakah Anda suka makanan asam/segar?",
    "suka_manis" => "Apakah Anda suka makanan manis?",
    "suka_ikan" => "Apakah Anda suka makanan berbahan ikan?",
    "suka_udang" => "Apakah Anda suka makanan berbahan udang?",
    "suka_berkuah" => "Apakah Anda suka makanan berkuah?",
    "suka_kue" => "Apakah Anda suka kue/jajanan tradisional?",
    "suka_makanan_berat" => "Apakah Anda sedang mencari makanan berat (bukan cemilan)?",
    "berbahan_sagu" => "Apakah Anda tertarik makanan berbahan dasar sagu?",
    "acara_formal" => "Apakah makanan ini untuk acara resmi/adat?"
];

// Deskripsi singkat tiap makanan untuk ditampilkan di hasil
$deskripsi = [
    "Gulai Ikan Patin" => "Ikan patin segar dimasak dengan kuah kental berbumbu lengkuas, kunyit, serai, dan asam kandis. Simbol kemakmuran dalam acara adat.",
    "Gulai Belacan" => "Udang berkuah kental dari santan, terasi, kemiri, dan asam jawa. Cita rasa gurih pedas khas pesisir Riau.",
    "Asam Pedas Ikan" => "Ikan sungai dengan kuah asam pedas yang berkelas, sering disajikan dalam acara-acara resmi.",
    "Lakse Kuah" => "Mi sagu kenyal disiram kuah santan kaya rempah, dilengkapi ikan dan bumbu tradisional.",
    "Mie Sagu" => "Mi kenyal dari tepung sagu, warisan kuliner pesisir Riau, disajikan dengan ikan teri dan sambal.",
    "Roti Jala" => "Adonan tipis berpola jaring, dinikmati dengan kuah kari atau santan durian yang manis gurih.",
    "Bolu Kemojo" => "Kue cetakan bunga delapan kelopak beraroma pandan, dulunya hidangan istimewa para raja dan bangsawan.",
    "Lopek Bugi" => "Ketan berisi kelapa dan gula merah, dibungkus daun pisang, jajanan wajib bagi para bangsawan dahulu kala.",
    "Kue Bangkit" => "Kue renyah berbahan sagu dan santan yang meleleh di mulut, primadona saat Lebaran tiba.",
    "Sup Tunjang" => "Kaldu tulang kaki sapi yang gurih dan kaya, dengan daging empuk menempel di tulangnya.",
];

$keys = array_keys($questions);

if (!isset($_SESSION['nomor'])) {
    $_SESSION['nomor'] = 0;
    $_SESSION['fakta'] = [];
}

// Simpan jawaban yang baru disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $key = $keys[$_SESSION['nomor']];
    $_SESSION['fakta'][$key] = (float) $_POST['jawaban'];
    $_SESSION['nomor']++;
    header("Location: index.php");
    exit;
}

$selesai = ($_SESSION['nomor'] >= count($questions));
$makanan = null;

if ($selesai) {
    $fakta = $_SESSION['fakta'];

    $ch = curl_init("http://127.0.0.1:5020/makanan");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fakta));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    $response = curl_exec($ch);
    curl_close($ch);

    $namamakananYUNG = json_decode($response, true);
    $makanan = $namamakananYUNG['makanan'] ?? 'Tidak ditemukan';

    session_destroy();
} else {
    $key = $keys[$_SESSION['nomor']];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pakar Kuliner Melayu Riau</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fdf6e3 0%, #f7e7c4 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .header-melayu {
            text-align: center;
            margin-bottom: 24px;
        }

        .header-melayu .label {
            font-size: 12px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #8b2635;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .header-melayu h1 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: #5c1a1a;
            font-weight: 700;
        }

        .header-melayu .ornamen {
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, transparent, #d4af37, transparent);
            margin: 12px auto;
        }

        .card {
            background: #fffdf8;
            border: 1px solid #e8d4a0;
            border-radius: 16px;
            padding: 36px 32px;
            max-width: 460px;
            width: 100%;
            position: relative;
            box-shadow: 0 10px 40px rgba(139, 38, 53, 0.08);
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #8b2635, #d4af37, #8b2635);
            border-radius: 16px 16px 0 0;
        }

        .pertanyaan-progress {
            font-size: 12px;
            color: #b08968;
            font-weight: 500;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .pertanyaan-teks {
            font-size: 19px;
            color: #3d2817;
            font-weight: 500;
            line-height: 1.5;
            margin-bottom: 24px;
        }

        select[name="jawaban"] {
            width: 100%;
            padding: 14px 16px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            border: 1.5px solid #e8d4a0;
            border-radius: 10px;
            background: #fffdf8;
            color: #3d2817;
            margin-bottom: 18px;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%238b2635' stroke-width='2' fill='none'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            transition: border-color 0.2s;
        }

        select[name="jawaban"]:focus {
            outline: none;
            border-color: #8b2635;
        }

        input[type="submit"] {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #8b2635, #6e1d29);
            color: #fdf6e3;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
            letter-spacing: 0.5px;
        }

        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(139, 38, 53, 0.25);
        }

        input[type="submit"]:active {
            transform: translateY(0);
        }

        .hasil-wrapper {
            text-align: center;
        }

        .hasil-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 16px;
            background: linear-gradient(135deg, #fdf6e3, #f7e7c4);
            border: 2px solid #d4af37;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .hasil-label {
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #b08968;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .hasil-nama {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 700;
            color: #5c1a1a;
            margin-bottom: 14px;
            line-height: 1.3;
        }

        .hasil-deskripsi {
            font-size: 14px;
            color: #6b5444;
            line-height: 1.7;
            margin-bottom: 24px;
            padding: 0 8px;
        }

        .btn-ulang {
            display: inline-block;
            padding: 12px 28px;
            background: transparent;
            border: 1.5px solid #8b2635;
            color: #8b2635;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-ulang:hover {
            background: #8b2635;
            color: #fdf6e3;
        }

        .footer-melayu {
            text-align: center;
            margin-top: 20px;
            font-size: 11px;
            color: #b08968;
            letter-spacing: 1px;
        }

        .portofolio-wrapper {
            max-width: 720px;
            width: 100%;
            margin-top: 32px;
        }

        .portofolio-judul {
            text-align: center;
            margin-bottom: 18px;
        }

        .portofolio-judul .label {
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #8b2635;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .portofolio-judul h3 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: #5c1a1a;
            font-weight: 700;
        }

        .portofolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
        }

        .makanan-card {
            background: #fffdf8;
            border: 1px solid #e8d4a0;
            border-radius: 12px;
            padding: 14px;
            text-align: center;
            transition: transform 0.15s, border-color 0.15s;
        }

        .makanan-card:hover {
            transform: translateY(-3px);
            border-color: #d4af37;
        }

        .makanan-card .icon {
            font-size: 22px;
            margin-bottom: 8px;
        }

        .makanan-card .nama {
            font-size: 13px;
            font-weight: 600;
            color: #5c1a1a;
            margin-bottom: 4px;
            line-height: 1.3;
        }

        .makanan-card .tag {
            font-size: 10px;
            color: #b08968;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>

    <div>
        <div class="header-melayu">
            <p class="label">Bumi Lancang Kuning</p>
            <h1>Sistem Pakar Kuliner Melayu Riau</h1>
            <div class="ornamen"></div>
        </div>

        <?php if (!$selesai): ?>
            <!-- CARD PERTANYAAN -->
            <div class="card">
                <p class="pertanyaan-progress">
                    Pertanyaan <?= $_SESSION['nomor'] + 1 ?> dari <?= count($questions) ?>
                </p>
                <p class="pertanyaan-teks"><?= htmlspecialchars($questions[$key]) ?></p>

                <form action="index.php" method="post">
                    <select name="jawaban" required>
                        <option value="" disabled selected>Pilih jawaban Anda</option>
                        <option value="0">Sangat tidak suka</option>
                        <option value="1">Tidak suka</option>
                        <option value="2">Sedang</option>
                        <option value="3">Sedikit suka</option>
                        <option value="4">Suka</option>
                        <option value="5">Sangat suka</option>
                    </select>

                    <input type="submit" value="Lanjutkan">
                </form>
            </div>

            <!-- PORTOFOLIO MAKANAN ADAT MELAYU -->
            <div class="portofolio-wrapper">
                <div class="portofolio-judul">
                    <p class="label">Sambil menjawab</p>
                    <h3>Kenali kuliner adat Melayu Riau</h3>
                </div>
                <div class="portofolio-grid">
                    <?php
                    $iconMakanan = [
                        "Gulai Ikan Patin" => "🐟",
                        "Gulai Belacan" => "🦐",
                        "Asam Pedas Ikan" => "🌶️",
                        "Lakse Kuah" => "🍜",
                        "Mie Sagu" => "🍝",
                        "Roti Jala" => "🥞",
                        "Bolu Kemojo" => "🧁",
                        "Lopek Bugi" => "🍡",
                        "Kue Bangkit" => "🍪",
                        "Sup Tunjang" => "🍖",
                    ];
                    $tagMakanan = [
                        "Gulai Ikan Patin" => "Hidangan adat",
                        "Gulai Belacan" => "Hidangan sehari-hari",
                        "Asam Pedas Ikan" => "Hidangan resmi",
                        "Lakse Kuah" => "Hidangan berat",
                        "Mie Sagu" => "Hidangan pesisir",
                        "Roti Jala" => "Hidangan acara",
                        "Bolu Kemojo" => "Kue tradisional",
                        "Lopek Bugi" => "Kue tradisional",
                        "Kue Bangkit" => "Kue Lebaran",
                        "Sup Tunjang" => "Hidangan keluarga",
                    ];
                    foreach ($deskripsi as $namaMakanan => $isiDeskripsi):
                    ?>
                        <div class="makanan-card">
                            <div class="icon"><?= $iconMakanan[$namaMakanan] ?? '🍽️' ?></div>
                            <p class="nama"><?= htmlspecialchars($namaMakanan) ?></p>
                            <p class="tag"><?= htmlspecialchars($tagMakanan[$namaMakanan] ?? '') ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        <?php else: ?>
            <!-- CARD HASIL -->
            <div class="card hasil-wrapper">
                <div class="hasil-icon">🍽️</div>
                <p class="hasil-label">Rekomendasi untuk Anda</p>
                <h2 class="hasil-nama"><?= htmlspecialchars($makanan) ?></h2>
                <p class="hasil-deskripsi">
                    <?= htmlspecialchars($deskripsi[$makanan] ?? 'Hidangan khas Melayu Riau yang kaya rempah dan tradisi.') ?>
                </p>
                <a href="index.php" class="btn-ulang">Coba Lagi</a>
            </div>
        <?php endif; ?>

        <p class="footer-melayu">Warisan Kuliner Melayu Riau &mdash; Sistem Pakar Certainty Factor</p>
    </div>

</body>
</html>