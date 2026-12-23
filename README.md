# İnternet Programcılığı Dersi Projesi

Üyelik sistemi olan kişisel blog sitesi. Ders notlarını, HTML/CSS, JavaScript ve PHP/MySQL tanıtım sayfalarını ve JavaScript ödev uygulamalarını içerir.

**Teknolojiler:** PHP, MySQL/MariaDB, HTML, CSS, JavaScript

## Özellikler

- Kayıt olma, giriş ve çıkış (oturum yönetimi)
- `password_hash` ile şifre saklama ve hazırlanmış SQL sorguları
- Formlarda CSRF koruması ve girişte oturum kimliği yenileme
- JavaScript örnekleri: fare, klavye, form ve pencere olayları, diyalog kutuları, zamanlayıcılar, DOM işlemleri, döngüler, try-catch

## Klasör yapısı

| Yol | İçerik |
|---|---|
| `*.php` | Site sayfaları ve üyelik işlemleri |
| `style.css`, `giriskayit.css` | Stil dosyaları |
| `javascript ödev/` | JavaScript ödev uygulamaları |
| `veritabanı/` | Veritabanı tablo yapısı |
| `images/` | Görseller |

## Kurulum (XAMPP)

1. Projeyi `htdocs/internet-programciligi-projesi` klasörüne kopyalayın.
2. Apache ve MySQL'i başlatın.
3. phpMyAdmin'de `kullanici_sistemi` adlı veritabanını oluşturun ve `veritabanı/kullanici_sistemi.sql` dosyasını içe aktarın.
4. Tarayıcıda `http://localhost/internet-programciligi-projesi/anasayfa.php` adresini açın.
5. `kayit.php` sayfasından bir hesap oluşturun.

`baglanti.php` XAMPP'ın varsayılan yerel ayarlarını (`root`, boş şifre) kullanır; yayına alınacak bir sunucuda değiştirilmelidir.
