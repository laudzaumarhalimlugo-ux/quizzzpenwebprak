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

// =============================================
// BACKEND LOGIC KAMU — TIDAK DIUBAH SAMA SEKALI
// =============================================

?>
<?php if(!isset($_SESSION['nomor'])){ 

            $_SESSION['nomor'] = 0;
            $_SESSION['fakta'] = [];}
            ?>
          <?php
           $makanan = "";
           if ($_SERVER["REQUEST_METHOD"] == "POST") {
               $keys = array_keys($questions);
               $key = $keys[$_SESSION['nomor']];
               $_SESSION['fakta'][$key] =  (float) $_POST['jawaban'];
               $_SESSION['nomor']++;
               header("Location:before.php");
               exit;
               }
               
                 $selesai = $_SESSION['nomor'] >= count($questions);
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
                           
              $makanan = $namamakananYUNG['makanan'];
            
                     session_destroy();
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
        .card.hasil-wrapper{
    overflow:hidden;
    padding:0;
}

.hasil-gambar{
    width:100%;
    height:270px;
    object-fit:cover;
    margin:0;
    border:none;
    border-radius:16px 16px 0 0;
    box-shadow:none;
}

.hasil-content{
    padding:30px;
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
        /* ===========================
   PORTOFOLIO MAKANAN
=========================== */

.portofolio-wrapper{
    margin-top:40px;
}

.portofolio-judul{
    text-align:center;
    margin-bottom:25px;
}

.portofolio-judul .label{
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:2px;
    color:#8b2635;
    font-weight:600;
}

.portofolio-judul h3{
    margin-top:8px;
    font-family:'Playfair Display', serif;
    color:#5c1a1a;
    font-size:28px;
}

.portofolio-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:24px;
    align-items:stretch;
}

/* ===========================
   CARD MAKANAN
=========================== */

.makanan-card{
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
    transition:.35s;
    display:flex;
    flex-direction:column;
    text-align:center;
    border:1px solid rgba(212,175,55,.25);
}

.makanan-card:hover{
    transform:translateY(-8px);
    box-shadow:0 18px 40px rgba(0,0,0,.15);
}

/* FOTO */

.makanan-card img{
    width:100%;
    height:170px;
    object-fit:cover;
    display:block;
    transition:.4s;
}

.makanan-card:hover img{
    transform:scale(1.08);
}

/* NAMA */

.makanan-card .nama{
    font-family:'Playfair Display', serif;
    font-size:20px;
    font-weight:700;
    color:#5c1a1a;
    margin:18px 15px 8px;
    min-height:55px;

    display:flex;
    align-items:center;
    justify-content:center;
}

/* TAG */

.makanan-card .tag{
    display:inline-block;
    margin:0 auto 20px;
    padding:8px 18px;
    background:linear-gradient(135deg,#d4af37,#f4d76c);
    color:#5c1a1a;
    font-size:13px;
    font-weight:600;
    border-radius:999px;
    box-shadow:0 4px 10px rgba(212,175,55,.25);
}

/* RESPONSIVE */

@media(max-width:768px){

    .portofolio-grid{
        grid-template-columns:repeat(auto-fit,minmax(160px,1fr));
        gap:18px;
    }

    .makanan-card img{
        height:140px;
    }

    .makanan-card .nama{
        font-size:18px;
        min-height:50px;
    }

}
.navbar{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    background:#8b2635;
    border-bottom:4px solid #d4af37;
    z-index:999;
}

.navbar-container{
    max-width:1200px;
    margin:auto;
    padding:15px 25px;

    display:flex;
    justify-content:space-between;
    align-items:center;
}

.navbar-brand{
    display:flex;
    align-items:center;
    gap:15px;
}

.navbar-logo{
    font-size:30px;
}

.navbar-title h2{
    color:white;
    font-size:25px;
    margin:0;
    font-family:'Playfair Display',serif;
}

.navbar-title span{
    color:#f4d76c;
    font-size:13px;
}

.navbar-menu{
    display:flex;
    list-style:none;
    gap:30px;
}

.navbar-menu a{
    color:white;
    text-decoration:none;
    font-weight:600;
    transition:.3s;
}

.navbar-menu a:hover{
    color:#f4d76c;
}
/* Agar konten tidak tertutup navbar */

body{
    padding-top:95px;
}
    </style>
</head>
<body>
<nav class="navbar">
    <div class="navbar-container">

        <div class="navbar-brand">
            <div class="navbar-logo">🏛️</div>

            <div class="navbar-title">
                <h2>Portofolio Makanan Adat Melayu</h2>
                <span>Warisan Kuliner Khas Riau</span>
            </div>
        </div>

        <ul class="navbar-menu">
            <li><a href="#rekomendasi">Rekomendasi</a></li>
            <li><a href="#portofolio">Profil</a></li>
        </ul>

    </div>
</nav>
    <div>
        <div id="rekomendasi" class="header-melayu">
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

                <?php $keys = array_keys($questions);
                      $key = $keys[$_SESSION['nomor']]; ?>

                <p class="pertanyaan-teks"><?= $questions[$key] ?></p>

                <form action="before.php" method="post">
          <div class="pilihan-jawaban">

    <label>
        <input type="radio" name="jawaban" value="0" required>
        ☆
    </label>
    <br>

    <label>
        <input type="radio" name="jawaban" value="1">
        ⭐
    </label>
    <br>
    <label>
        <input type="radio" name="jawaban" value="2">
        ⭐⭐
    </label>
    <br>
    <label>
        <input type="radio" name="jawaban" value="3">
        ⭐⭐⭐
    </label>
    <br>
    <label>
        <input type="radio" name="jawaban" value="4">
        ⭐⭐⭐⭐
    </label>
    <br>
    <label>
        <input type="radio" name="jawaban" value="5">
        ⭐⭐⭐⭐⭐
    </label>


</div>          <input type="submit" value="Submit">
                </form>
            </div>
            <div id="portofolio" class="portofolio-wrapper">
                <div class="portofolio-judul">
                    <p class="label">Sambil menjawab</p>
                    <h3 >Kenali kuliner adat Melayu Riau</h3>
                </div>
                <div class="portofolio-grid">
                    <?php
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

                    $iconMakanan = [
                        "Gulai Ikan Patin" => "ikanpatin.jpg",
                        "Gulai Belacan" => "belacan.jpg",
                        "Asam Pedas Ikan" => "AsamPedasIkan.jpg",
                        "Lakse Kuah" => "Lakse Kuah.jpg",
                        "Mie Sagu" => "MieSagu.jpg",
                        "Roti Jala" => "Rotijala.jpg",
                        "Bolu Kemojo" => "BoluKemojo.jpg",
                        "Lopek Bugi" => "LopekBugi.jpg",
                        "Kue Bangkit" => "KueBangkit.jpg",
                        "Sup Tunjang" => "SupTunjang.jpg",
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
                            <img src="<?php echo $iconMakanan[$namaMakanan]; ?>" >
                            <p class="nama"><?= htmlspecialchars($namaMakanan) ?></p>
                            <p class="tag"><?= htmlspecialchars($tagMakanan[$namaMakanan] ?? '') ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>


        <?php else: ?>
           <?php
            $iconMakanan = [
                        "Gulai Ikan Patin" => "ikanpatin.jpg",
                        "Gulai Belacan" => "belacan.jpg",
                        "Asam Pedas Ikan" => "AsamPedasIkan.jpg",
                        "Lakse Kuah" => "Lakse Kuah.jpg",
                        "Mie Sagu" => "MieSagu.jpg",
                        "Roti Jala" => "Rotijala.jpg",
                        "Bolu Kemojo" => "BoluKemojo.jpg",
                        "Lopek Bugi" => "LopekBugi.jpg",
                        "Kue Bangkit" => "KueBangkit.jpg",
                        "Sup Tunjang" => "SupTunjang.jpg",
                    ];?>  
<div class="card hasil-wrapper">

    <img class="hasil-gambar"
         src="<?= $iconMakanan[$makanan] ?>"
         alt="<?= $makanan ?>">

    <div class="hasil-content">

        <p class="hasil-label">REKOMENDASI UNTUK ANDA</p>

        <h2 class="hasil-nama"><?= $makanan ?></h2>

        <p class="hasil-deskripsi">
            Itulah rekomendasi makanan khas Melayu Riau untuk Anda.
        </p>

        <a href="before.php" class="btn-ulang">Kembali</a>

    </div>

</div>
        <?php endif; ?>

        <p class="footer-melayu">Warisan Kuliner Melayu Riau &mdash; Sistem Pakar Certainty Factor</p>
    </div>

</body>
</html>