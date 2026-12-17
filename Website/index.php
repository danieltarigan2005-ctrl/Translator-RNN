
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinguaRNN - AI Translator</title>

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

        .header-label {
            font-size: 13px;
            color: #64748b;
            background: #f1f5f9;
            padding: 9px 15px;
            border-radius: 30px;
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

        select {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: #1e293b;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .swap-button {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 1px solid #e2e8f0;
            background: white;
            color: #5368dc;
            font-size: 22px;
            cursor: pointer;
            transition: .2s;
        }

        .swap-button:hover {
            background: #eef2ff;
            transform: rotate(180deg);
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
        }

        .text-panel:focus-within {
            border-color: #8192ef;
            box-shadow: 0 0 0 3px #eef2ff;
        }

        .panel-title {
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 15px;
        }

        textarea {
            width: 100%;
            height: 175px;
            border: none;
            outline: none;
            resize: vertical;
            font-size: 16px;
            color: #1e293b;
            line-height: 1.7;
            background: transparent;
        }

        textarea::placeholder {
            color: #a0aec0;
        }

        .output {
            background: #f8faff;
        }

        .output-text {
            min-height: 175px;
            font-size: 16px;
            line-height: 1.7;
            color: #334155;
            overflow-wrap: anywhere;
        }

        .translate-button {
            width: 100%;
            margin-top: 25px;
            padding: 17px;
            border: none;
            border-radius: 12px;
            color: white;
            background: linear-gradient(110deg, #4361ee, #8054e9);
            font-size: 16px;
            font-weight: 700;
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

            .language-box select {
                font-size: 12px;
            }

            .swap-button {
                width: 38px;
                height: 38px;
            }

            .text-area {
                grid-template-columns: 1fr;
            }

            textarea, .output-text {
                height: 125px;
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

        <h1>Silahkan Gunakan <span>Translator</span></h1>

        <p>
            Terjemahkan kalimat Indonesia dan Inggris
            dengan mudah menggunakan teknologi jaringan saraf tiruan.
        </p>
    </section>

    <div class="translator">

        <form action="proses.php" method="POST" id="translatorForm">

            <div class="language-area">

                <div class="language-box">
                    <label>BAHASA SUMBER</label>

                    <select id="arahSumber">
                        <option value="id">🇮🇩 Indonesia</option>
                        <option value="en">🇬🇧 English</option>
                    </select>
                </div>

                <button type="button" class="swap-button"
                    onclick="tukarBahasa()" title="Tukar bahasa">
                    ⇄
                </button>

                <div class="language-box">
                    <label>BAHASA TUJUAN</label>

                    <select id="arahTujuan">
                        <option value="en">🇬🇧 English</option>
                        <option value="id">🇮🇩 Indonesia</option>
                    </select>
                </div>

            </div>

            <input type="hidden" name="arah" id="arah" value="id_en">

            <div class="text-area">

                <div class="text-panel">
                    <div class="panel-title" id="inputLabel">
                        INDONESIA
                    </div>

                    <textarea
                        name="teks"
                        id="teks"
                        placeholder="Masukkan kalimat yang ingin diterjemahkan..."
                        required
                    ></textarea>
                </div>

                <div class="text-panel output">
                    <div class="panel-title" id="outputLabel">
                        ENGLISH
                    </div>

                    <div class="output-text">
                        Hasil terjemahan akan muncul setelah kamu menekan tombol terjemahkan.
                    </div>
                </div>

            </div>

            <button type="submit" class="translate-button">
                ✦ &nbsp; Terjemahkan Sekarang
            </button>

        </form>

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

<script>
    const sumber = document.getElementById("arahSumber");
    const tujuan = document.getElementById("arahTujuan");
    const arah = document.getElementById("arah");

    function updateBahasa() {
        const isIndonesia = sumber.value === "id";

        tujuan.value = isIndonesia ? "en" : "id";
        arah.value = isIndonesia ? "id_en" : "en_id";

        document.getElementById("inputLabel").textContent =
            isIndonesia ? "INDONESIA" : "ENGLISH";

        document.getElementById("outputLabel").textContent =
            isIndonesia ? "ENGLISH" : "INDONESIA";
    }

    function tukarBahasa() {
        sumber.value = sumber.value === "id" ? "en" : "id";
        updateBahasa();
    }

    sumber.addEventListener("change", updateBahasa);

    tujuan.addEventListener("change", function() {
        sumber.value = tujuan.value === "en" ? "id" : "en";
        updateBahasa();
    });

    updateBahasa();
</script>

</body>
</html>
ssssss