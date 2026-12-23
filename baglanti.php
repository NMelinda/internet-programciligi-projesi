<?php
$host = "localhost";
$kullanici = "root";
$sifre = "";
$veritabani = "kullanici_sistemi";

// Bağlantıyı oluştur
$baglanti = new mysqli($host, $kullanici, $sifre, $veritabani);

// Hata kontrolü
if ($baglanti->connect_error) {
    die("Veritabanı bağlantı hatası: " . $baglanti->connect_error);
}
?>
