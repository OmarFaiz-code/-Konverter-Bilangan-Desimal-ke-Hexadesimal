<?php
//  Konverter Bilangan Desimal ke Hexadecimal

// Baca input (bisa via GET atau form)
$decimal = isset($_GET['n']) ? $_GET['n'] : (isset($_POST['decimal']) ? $_POST['decimal'] : null);
$result = null;
$error = null;

if ($decimal !== null && $decimal !== '') {
    if (!is_numeric($decimal) || strpos($decimal, '.') !== false) {
        $error = "Input harus berupa bilangan bulat!";
    } else {
        $num = intval($decimal);
        // Konversi manual ke hexadecimal
        if ($num == 0) {
            $result = "0";
        } else {
            $hexChars = "0123456789ABCDEF";
            $hex = "";
            $isNegative = $num < 0;
            $n = abs($num);
            while ($n > 0) {
                $remainder = $n % 16;
                $hex = $hexChars[$remainder] . $hex;
                $n = intdiv($n, 16);
            }
            if ($isNegative) $hex = "-" . $hex;
            $result = $hex;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konverter Desimal ke Hexadecimal</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #eee;
        }
        .container {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 40px;
            width: 420px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
        }
        h1 {
            text-align: center;
            font-size: 1.5rem;
            margin-bottom: 8px;
            color: #e94560;
        }
        p.subtitle {
            text-align: center;
            font-size: 0.85rem;
            color: #aaa;
            margin-bottom: 28px;
        }
        label {
            display: block;
            font-size: 0.9rem;
            margin-bottom: 6px;
            color: #ccc;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px 16px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.08);
            color: #fff;
            font-size: 1rem;
            outline: none;
            transition: border 0.3s;
        }
        input[type="text"]:focus {
            border-color: #e94560;
        }
        button {
            width: 100%;
            margin-top: 16px;
            padding: 13px;
            background: #e94560;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover { background: #c73652; }
        .result-box {
            margin-top: 24px;
            padding: 20px;
            background: rgba(233, 69, 96, 0.15);
            border: 1px solid rgba(233, 69, 96, 0.4);
            border-radius: 10px;
            text-align: center;
        }
        .result-box .label { font-size: 0.8rem; color: #aaa; margin-bottom: 6px; }
        .result-box .hex-value {
            font-size: 2rem;
            font-weight: bold;
            color: #e94560;
            letter-spacing: 3px;
            font-family: monospace;
        }
        .result-box .prefix { color: #888; font-size: 1.2rem; }
        .error-box {
            margin-top: 16px;
            padding: 12px 16px;
            background: rgba(255, 80, 80, 0.15);
            border: 1px solid rgba(255,80,80,0.4);
            border-radius: 8px;
            color: #ff6b6b;
            font-size: 0.9rem;
        }
        .info {
            margin-top: 16px;
            font-size: 0.8rem;
            color: #888;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>🔢 Desimal → Hexadecimal</h1>
    <p class="subtitle">Konverter bilangan desimal ke heksadesimal</p>

    <form method="POST">
        <label for="decimal">Masukkan Bilangan Desimal:</label>
        <input
            type="text"
            id="decimal"
            name="decimal"
            placeholder="Contoh: 255"
            value="<?= htmlspecialchars($decimal ?? '') ?>"
            autofocus
        >
        <button type="submit">Konversi</button>
    </form>

    <?php if ($error): ?>
        <div class="error-box">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php elseif ($result !== null): ?>
        <div class="result-box">
            <div class="label">Hasil Konversi:</div>
            <div class="hex-value">
                <span class="prefix">0x</span><?= htmlspecialchars($result) ?>
            </div>
            <div style="margin-top:10px; font-size:0.85rem; color:#aaa;">
                <?= htmlspecialchars($decimal) ?> (desimal) = 
                0x<?= htmlspecialchars($result) ?> (heksadesimal)
            </div>
        </div>
    <?php endif; ?>

    <div class="info">
        Dapat juga diakses via URL: <code>?n=255</code>
    </div>
</div>

<?php
// Juga handle akses via GET ?n=x untuk output langsung
if (isset($_GET['n']) && $result !== null && !$error) {
    // Sudah di-handle di atas
}
?>
</body>
</html>