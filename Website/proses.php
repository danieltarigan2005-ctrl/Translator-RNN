<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$teks = trim($_POST["teks"] ?? "");
$arah = $_POST["arah"] ?? "id_en";

if ($teks === "") {
    header("Location: index.php");
    exit;
}

if (!in_array($arah, ["id_en", "en_id"], true)) {
    $arah = "id_en";
}

$bahasaAsal = ($arah === "id_en") ? "Indonesia" : "English";
$bahasaTujuan = ($arah === "id_en") ? "English" : "Indonesia";

$url = "http://127.0.0.1:5001/translate";

$data = ["text" => $teks];

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_CONNECTTIMEOUT => 5,
    CURLOPT_TIMEOUT => 120
]);

$response = curl_exec($ch);
$error = curl_error($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

$hasil = "";

if ($response === false) {
    $hasil = "Tidak dapat terhubung ke server Python. Pastikan API Python sedang berjalan.";
} else {
    $responseData = json_decode($response, true);

    if ($status >= 200 && $status < 300 && isset($responseData["hasil"])) {
        $hasil = $responseData["hasil"];
    } else {
        $hasil = $responseData["error"] ?? "Terjadi kesalahan saat menerjemahkan.";
    }
}

function aman($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LunaRNN - Hasil Terjemahan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f4f6fb;
            color: #1e293b;
        }

        header {
            height: 75px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 8%;
            border-bottom: 1px solid #e8edf5;
        }

        .logo {
            font-size: 23px;
            font-weight: 800;
            color: #3157dc;
        }

        .logo span {
            color: #8b5cf6;
        }

        main {
            max-width: 1050px;
            margin: 65px auto;
            padding: 0 20px;
        }

        .hero {
            text-align: center;
            margin-bottom: 40px;
        }

        .hero-tag {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 30px;
            background: #e9eefe;
            color: #435bd2;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-size: 38px;
            margin: 0 0 12px;
            color: #172554;
        }

        .hero h1 span {
            color: #5268e8;
        }

        .hero p {
            color: #64748b;
            font-size: 15px;
            line-height: 1.7;
        }

        .translator {
            background: white;
            padding: 30px;
            border-radius: 22px;
            box-shadow: 0 15px 45px rgba(30, 50, 100, 0.08);
            border: 1px solid #edf0f7;
        }

        .language-area {
            display: grid;
            grid-template-columns: 1fr 55px 1fr;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .language-box {
            background: #f8faff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
        }

        .language-box label {
            display: block;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .language-name {
            color: #1e293b;
            font-size: 15px;
            font-weight: 600;
        }

        .swap-button {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 1px solid #e2e8f0;
            background: white;
            color: #5368dc;
            font-size: 22px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
        }

        .text-area {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .text-panel {
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            padding: 18px;
            background: white;
            min-width: 0;
        }

        .panel-title {
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 15px;
        }

        .output {
            background: #f8faff;
        }

        .output-text {
            min-height: 175px;
            font-size: 16px;
            line-height: 1.7;
            color: #334155;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .translate-button {
            display: block;
            width: 100%;
            margin-top: 25px;
            padding: 17px;
            border: none;
            border-radius: 12px;
            color: white;
            background: linear-gradient(110deg, #4361ee, #8054e9);
            font-size: 16px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .translate-button:hover {
            opacity: .92;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(75, 90, 220, .2);
        }

        .info {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
            margin-top: 28px;
            color: #94a3b8;
            font-size: 12px;
        }

        footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            padding: 25px;
        }

        @media(max-width: 650px) {
            header {
                padding: 0 20px;
            }

            main {
                margin: 35px auto;
            }

            .hero h1 {
                font-size: 29px;
            }

            .translator {
                padding: 18px;
            }

            .language-area {
                grid-template-columns: 1fr 40px 1fr;
                gap: 7px;
            }

            .language-box {
                padding: 11px 8px;
            }

            .language-name {
                font-size: 12px;
            }

            .swap-button {
                width: 38px;
                height: 38px;
            }

            .text-area {
                grid-template-columns: 1fr;
            }

            .output-text {
                min-height: 125px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">Luna<span>RNN.</span></div>
    </header>

    <main>

        <section class="hero">
            <div class="hero-tag">✦ SIMPLE RNN</div>

            <h1>Hasil <span>Penerjemah</span></h1>

            <p>
                Berikut adalah hasil penerjemahan kalimat menggunakan
                teknologi jaringan saraf tiruan.
            </p>
        </section>

        <div class="translator">

            <div class="language-area">

                <div class="language-box">
                    <label>BAHASA SUMBER</label>
                    <div class="language-name">
                        <?= aman($bahasaAsal) ?>
                    </div>
                </div>

                <div class="swap-button">⇄</div>

                <div class="language-box">
                    <label>BAHASA TUJUAN</label>
                    <div class="language-name">
                        <?= aman($bahasaTujuan) ?>
                    </div>
                </div>

            </div>

            <div class="text-area">

                <div class="text-panel">
                    <div class="panel-title">
                        <?= $arah === "id_en" ? "INDONESIA" : "ENGLISH" ?>
                    </div>

                    <div class="output-text"><?= aman($teks) ?></div>
                </div>

                <div class="text-panel output">
                    <div class="panel-title">
                        <?= $arah === "id_en" ? "ENGLISH" : "INDONESIA" ?>
                    </div>

                    <div class="output-text"><?= aman($hasil) ?></div>
                </div>

            </div>

            <a href="index.php" class="translate-button">
                ← &nbsp; Terjemahkan Lagi
            </a>

        </div>

        <div class="info">
            <span>✓ Indonesia - English</span>
            <span>✓ English - Indonesia</span>
            <span>✓ Powered by SimpleRNN</span>
        </div>

    </main>

    <footer>
        LinguaRNN © 2026 — Simple RNN Translation Project
    </footer>

</body>

</html>