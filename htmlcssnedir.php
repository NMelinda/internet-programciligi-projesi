<?php
session_start();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTML & CSS Nedir? - Nur Melek Sokur</title>
    <link rel="stylesheet" href="style.css">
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
        <h2>HTML & CSS Nedir?</h2>
        <hr>
        <p>
            HTML (HyperText Markup Language), web sayfalarının iskeletini oluşturan işaretleme dilidir.
            CSS (Cascading Style Sheets) ise bu yapıya stil kazandırmak, görsellik eklemek için kullanılır.
            HTML ile başlıklar, paragraflar, bağlantılar oluşturulurken; CSS ile renk, font, boşluk ve konumlandırma yapılır.
        </p>
    </div>
</main>

<footer>
    <div class="container">
        <p>© 2025 Nur Melek Sokur. Tüm hakları saklıdır.</p>
    </div>
</footer>

</body>
</html>
