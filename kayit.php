<?php
session_start();
include("baglanti.php");
require_once "csrf.php";

$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && !csrf_gecerli()) {
    $mesaj = "❌ Oturum süresi doldu, lütfen tekrar deneyin.";
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kullanici = $_POST["kullanici_adi"] ?? null;
    $sifre = $_POST["sifre"] ?? null;

    if ($kullanici && $sifre) {
        $sorgu = $baglanti->prepare("SELECT * FROM kullanicilar WHERE kullanici_adi = ?");
        $sorgu->bind_param("s", $kullanici);
        $sorgu->execute();
        $sonuc = $sorgu->get_result();

        if ($sonuc->num_rows > 0) {
            $mesaj = "❌ Bu kullanıcı adı zaten alınmış.";
        } else {
            $sifre_hash = password_hash($sifre, PASSWORD_DEFAULT);
            $ekle = $baglanti->prepare("INSERT INTO kullanicilar (kullanici_adi, sifre) VALUES (?, ?)");
            $ekle->bind_param("ss", $kullanici, $sifre_hash);
            $ekle->execute();
            $mesaj = "✅ Kayıt başarılı! Giriş yapabilirsiniz.";
            header("Refresh: 2; URL=giris.php");
        }
        $sorgu->close();
    } else {
        $mesaj = "❌ Lütfen tüm alanları doldurun.";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol - Nur Melek Sokur</title>
    <link rel="stylesheet" href="giriskayit.css">
</head>
<body>
<div class="container">
    <h1>Nur Melek Sokur</h1>
    <p class="subtitle">Yeni bir çilek! 🍓🌸 Hoş geldiniz!</p>

    <?php if (!empty($mesaj)) echo "<div class='message'>$mesaj</div>"; ?>

    <form method="post" action="">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <input type="text" name="kullanici_adi" placeholder="Kullanıcı Adı" required>
        <input type="password" name="sifre" placeholder="Şifre" required>
        <button type="submit" class="btn">Kayıt Ol</button>
    </form>

    <div class="alt-link">
        Zaten bir hesabınız var mı? <a href="giris.php">Giriş Yapın</a>
    </div>
</div>
</body>
</html>
