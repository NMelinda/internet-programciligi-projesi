<?php
session_start();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ders Notlarım - Nur Melek Sokur</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        nav {
            position: fixed;
            left: 0;
            width: 100%;
            height: 90px;
            background-color: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(8px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 60px;
            box-sizing: border-box;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            z-index: 1000;
        }

        nav .logo {
            font-size: 24px;
            font-weight: bold;
            color: #7a0026;
        }

        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 12px;
        }

        nav ul li a {
            text-decoration: none;
            color: #b83250;
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 6px;
            transition: background-color 0.3s ease;
        }

        nav ul li a:hover {
            background-color: rgba(122, 0, 38, 0.1);
        }

        .auth-buttons {
            display: flex;
            gap: 10px;
        }

        .auth-buttons a {
            text-decoration: none;
            padding: 8px 14px;
            background-color: #7a0026;
            color: white;
            border-radius: 6px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .auth-buttons a:hover {
            background-color: #5a001b;
        }

        main {
            flex: 1;
            padding-top: 110px; /* Nav yüksekliği + ekstra boşluk */
            padding-bottom: 100px; /* Footer ile çakışmasın */
            overflow-y: auto;
            box-sizing: border-box;
        }

        .hero-box {
            background-color: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            padding: 50px;
            border-radius: 20px;
            border: 2px solid #d68c94;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            animation: popIn 1.5s ease;
            text-align: center;
            max-width: 800px;
            margin: auto;
        }

        h2 {
            color: #7a0026;
            font-size: 36px;
            margin-bottom: 20px;
        }

        p {
            font-size: 18px;
            color: #b83250;
        }

        footer {
            background-color: #fff0f4;
            padding: 20px 0;
            text-align: center;
            color: #7a0026;
            font-weight: bold;
            font-size: 14px;
        }

        @keyframes popIn {
            0% {
                transform: scale(0.8);
                opacity: 0;
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>
</head>
<body>

<nav>
    <div class="logo">Nur Melek Sokur</div>
    <ul>
        <li><a href="anasayfa.php">Anasayfa</a></li>
        <li><a href="dersnotlarim.php">Ders Notlarım</a></li>
        <li><a href="javascriptnedir.php">JavaScript Nedir?</a></li>
        <li><a href="htmlcssnedir.php">HTML & CSS Nedir?</a></li>
        <li><a href="phpmysqlnedir.php">PHP & MYSQL Nedir?</a></li>
        <li><a href="iletisim.php">İletişim</a></li>
    </ul>
    <div class="auth-buttons">
        <?php if (isset($_SESSION['kullanici'])): ?>
            <a href="cikis.php">Çıkış Yap</a>
        <?php else: ?>
            <a href="giris.php">Giriş Yap</a>
            <a href="kayit.php">Kayıt Ol</a>
        <?php endif; ?>
    </div>
</nav>

<main>
    <div class="container hero-box">
        <h2>Ders Notlarım</h2>
        <hr>
        <p>Aşağıda JavaScript ödevi kapsamında yapılan uygulamalara ait bağlantıları ve açıklamaları bulabilirsiniz:</p>

        <div class="task">
            <h3>1) Mouse Events</h3>
            <p>Fare olaylarını algılayan uygulama.</p>
            <a href="javascript ödev/mouseEvents.html">Mouse Events Örneğini Aç</a>
        </div>

        <div class="task">
            <h3>2) Key Events</h3>
            <p>Klavye olaylarını algılayan uygulama.</p>
            <a href="javascript ödev/keyEvents.html">Key Events Örneğini Aç</a>
        </div>

        <div class="task">
            <h3>3) Form Events</h3>
            <p>Form olaylarını algılayan uygulama.</p>
            <a href="javascript ödev/formEvents.html">Form Events Örneğini Aç</a>
        </div>

        <div class="task">
            <h3>4) Window Events</h3>
            <p>Pencere olaylarını algılayan uygulama.</p>
            <a href="javascript ödev/windowEvents.html">Window Events Örneğini Aç</a>
        </div>

        <div class="task">
            <h3>5) Dialog Boxes</h3>
            <p>Diyalog kutularını gösteren uygulama.</p>
            <a href="javascript ödev/dialogBoxes.html">Dialog Boxes Örneğini Aç</a>
        </div>

        <div class="task">
            <h3>6) Times</h3>
            <p>Zamanlayıcılar ile çalışan uygulama.</p>
            <a href="javascript ödev/times.html">Times Örneğini Aç</a>
        </div>

        <div class="task">
            <h3>7) DOM İşlemleri</h3>
            <ul>
                <li><a href="javascript ödev/dom1-createElement.html">DOM-1: Yeni element oluşturma</a></li>
                <li><a href="javascript ödev/dom2-update.html">DOM-2: Element güncelleme</a></li>
                <li><a href="javascript ödev/dom3-remove.html">DOM-3: Element kaldırma</a></li>
                <li><a href="javascript ödev/dom4-innerHTML.html">DOM-4: innerHTML kullanımı</a></li>
            </ul>
        </div>

        <div class="task">
            <h3>8) Döngüler</h3>
            <ul>
                <li><a href="javascript ödev/loops1For.html">For Döngüsü</a></li>
                <li><a href="javascript ödev/loops2While.html">While Döngüsü</a></li>
                <li><a href="javascript ödev/loops3DoWhile.html">Do-While Döngüsü</a></li>
                <li><a href="javascript ödev/loops4BreakCon.html">Break / Continue</a></li>
            </ul>
        </div>

        <div class="task">
            <h3>9) Try-Catch</h3>
            <p>Hata yönetimi uygulamaları.</p>
            <a href="javascript ödev/tryCatch.html">Try-Catch Örneğini Aç</a><br>
            <a href="javascript ödev/tryCatchNewExample.html">Try-Catch2 Örneğini Aç</a>
        </div>
    </div>
</main>

<footer>
    <div class="container">
        <p>© 2025 Nur Melek Sokur. Tüm hakları saklıdır.</p>
    </div>
</footer>

</body>
</html>
