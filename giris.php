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

    $sorgu = $baglanti->prepare("SELECT * FROM kullanicilar WHERE kullanici_adi = ?");
    $sorgu->bind_param("s", $kullanici);
    $sorgu->execute();
    $sonuc = $sorgu->get_result();

    $veri = $sonuc->fetch_assoc();
    if ($veri && password_verify($sifre ?? "", $veri["sifre"])) {
        // Oturum sabitleme saldırısına karşı girişte oturum kimliğini yenile
        session_regenerate_id(true);
        $_SESSION["kullanici"] = $kullanici;
        header("Location: anasayfa.php");
        exit();
    }
    // Hangi bilginin yanlış olduğunu belli etmemek için tek mesaj
    $mesaj = "❌ Kullanıcı adı veya şifre hatalı.";

    $sorgu->close();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap - Nur Melek Sokur</title>
    <link rel="stylesheet" href="giriskayit.css">
</head>
<body>
<div class="container">
    <h1>Nur Melek Sokur</h1>
    <p class="subtitle">Tekrar hoş geldin 🌸</p>

    <?php if (!empty($mesaj)) echo "<div class='message'>$mesaj</div>"; ?>

    <form method="post" action="">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <input type="text" name="kullanici_adi" placeholder="Kullanıcı Adı" required>
        <input type="password" name="sifre" placeholder="Şifre" required>
        <button type="submit" class="btn">Giriş Yap</button>
    </form>

    <div class="alt-link">
        Hesabınız yok mu? <a href="kayit.php">Kayıt olun</a>
    </div>
</div>

</body>
</html>
