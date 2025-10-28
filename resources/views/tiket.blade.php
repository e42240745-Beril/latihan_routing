<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title> Selamat Datang di Sistem Tiket Wisata </title>
<style>
    /* 🌈 Background & dasar halaman */
    body {
        margin: 0;
        overflow: hidden;
        font-family: 'Segoe UI', 'Poppins', sans-serif;
        background: linear-gradient(135deg, #b8c6db 0%, #f5f7fa 100%);
        color: #333;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        position: relative;
        animation: fadeIn 1.2s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* 🧜‍♀️ Ombak lembut */
    .wave {
        position: absolute;
        bottom: 0;
        width: 200%;
        height: 200px;
        background: rgba(173, 216, 230, 0.4);
        border-radius: 50%;
        animation: waveMove 12s linear infinite;
    }
    .wave:nth-child(1) { opacity: 0.4; animation-duration: 14s; }
    .wave:nth-child(2) { bottom: 20px; opacity: 0.6; animation-duration: 9s; }
    @keyframes waveMove {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    /* ✨ Sparkle berkilau */
    .sparkle {
        position: absolute;
        width: 5px;
        height: 5px;
        background: rgba(255,255,255,0.8);
        border-radius: 50%;
        animation: sparkle 3s infinite ease-in-out;
    }
    @keyframes sparkle {
        0%, 100% { transform: scale(0.7); opacity: 0.7; }
        50% { transform: scale(1.4); opacity: 1; }
    }

    /* 🪞 Kartu utama */
    .card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 40px 50px;
        width: 420px;
        text-align: center;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        z-index: 5;
        animation: slideUp 1.3s ease;
    }

    @keyframes slideUp {
        from { transform: translateY(60px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    h1 {
        font-size: 26px;
        color: #004e92;
        margin-bottom: 20px;
        text-shadow: 1px 1px 2px #fff;
    }

    h2 {
        font-size: 20px;
        color: #005b99;
        margin-bottom: 10px;
    }

    p {
        font-size: 17px;
        color: #00334d;
    }

    .duyung {
        font-size: 42px;
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%,100% { transform: translateY(0); }
        50% { transform: translateY(-12px); }
    }

    a {
        display: inline-block;
        margin: 8px 6px;
        padding: 8px 15px;
        color: #fff;
        background: linear-gradient(90deg, #4facfe, #00f2fe);
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 3px 6px rgba(0,0,0,0.2);
    }
    a:hover {
        transform: scale(1.05);
        background: linear-gradient(90deg, #00f2fe, #4facfe);
    }

    footer {
        position: absolute;
        bottom: 15px;
        color: #004d7a;
        font-size: 14px;
        text-shadow: 1px 1px 1px #fff;
    }

    /* 🐠 Ikan berenang */
    .fish {
        position: absolute;
        font-size: 28px;
        animation: swim 15s linear infinite;
    }
    .fish:nth-child(3) { top: 55%; left: -60px; animation-delay: 0s; }
    .fish:nth-child(4) { top: 65%; left: -100px; animation-delay: 3s; }
    .fish:nth-child(5) { top: 75%; left: -140px; animation-delay: 6s; }

    @keyframes swim {
        0% { transform: translateX(-10%); }
        100% { transform: translateX(120vw); }
    }
</style>
</head>
<body>

    <!-- Sparkle -->
    <script>
        for (let i = 0; i < 25; i++) {
            const s = document.createElement('div');
            s.className = 'sparkle';
            s.style.left = Math.random() * 100 + '%';
            s.style.top = Math.random() * 100 + '%';
            s.style.animationDelay = Math.random() * 2 + 's';
            document.body.appendChild(s);
        }
    </script>

    <!-- Ombak -->
    <div class="wave"></div>
    <div class="wave"></div>

    <!-- Ikan -->
    <div class="fish">🐠</div>
    <div class="fish">🐡</div>
    <div class="fish">🐟</div>

    <!-- Kartu utama -->
    <div class="card">
        <div class="duyung">🧜‍♀️</div>
        <h1> Selamat Datang di Sistem Tiket Wisata </h1>
        <p><strong>Tempat Wisata:</strong> {{ $tempat }}</p>
        <p><strong>Harga Tiket:</strong> Rp {{ number_format($harga, 0, ',', '.') }}</p>
        <br>
        <div>
            <a href="/tiket/Papuma/20000">Papuma</a>
            <a href="/tiket/WatuUlo/15000">Watu Ulo</a>
            <a href="/tiket/PancerPuger/10000">Pancer Puger</a>
        </div>
    </div>

    <footer>© 2025 Laravel Routing — Princess Ocean Fantasy 💎</footer>
</body>
</html>
