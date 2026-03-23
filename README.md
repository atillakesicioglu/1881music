# 1881 Music - Kurumsal Web Sitesi + Admin Paneli

Modern, mobil uyumlu müzik şirketi web sitesi ve tam özellikli yönetim paneli.

Portfolyo: PHP + MySQL; yerel geliştirme XAMPP/WAMP. Canlı ortamda `SITE_URL` ve veritabanı bilgilerini güncelleyin.

## 🛠 Kurulum

### 1. Veritabanı Kurulumu (phpMyAdmin)

1. phpMyAdmin'i açın (`http://localhost/phpmyadmin`)
2. "İçe Aktar" (Import) sekmesine tıklayın
3. `install/setup.sql` dosyasını seçin ve import edin
4. `1881music` veritabanı otomatik oluşturulur

### 2. Veritabanı Bağlantısı

`config/database.php` dosyasını açın ve düzenleyin:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', '1881music');
define('DB_USER', 'root');       // MySQL kullanıcınız
define('DB_PASS', '');           // MySQL şifreniz

define('SITE_URL', 'http://localhost/1881music-cursor');
```

### 3. XAMPP/WAMP Klasörü

Projeyi şuraya kopyalayın:
- XAMPP: `C:\xampp\htdocs\1881music-cursor\`
- WAMP:  `C:\wamp\www\1881music-cursor\`

### 4. Siteyi Açın

- **Ana Site:** `http://localhost/1881music-cursor/`
- **Admin Panel:** `http://localhost/1881music-cursor/admin/`

---

## 🔐 Admin Giriş Bilgileri

| Alan | Değer |
|------|-------|
| Kullanıcı Adı | `admin` |
| Şifre | `admin123` |

> ⚠️ **Güvenlik:** Canlıya geçmeden önce şifreyi değiştirin!

---

## 📁 Dosya Yapısı

```
1881music-cursor/
├── index.php              → Anasayfa
├── hakkimizda.php         → Hakkımızda
├── sanatcilar.php         → Sanatçılar listesi
├── sanatci-detay.php      → Sanatçı detay sayfası
├── iletisim.php           → İletişim
├── 404.php                → 404 sayfası
├── config/
│   └── database.php       → Veritabanı ayarları
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── functions.php
├── admin/
│   ├── index.php          → Dashboard
│   ├── login.php          → Giriş
│   ├── artists.php        → Sanatçı yönetimi
│   ├── songs.php          → Şarkı yönetimi
│   ├── messages.php       → İletişim mesajları
│   └── settings.php       → Site ayarları
├── assets/
│   ├── css/
│   │   ├── style.css      → Ana site CSS
│   │   └── admin.css      → Admin panel CSS
│   └── js/
│       └── main.js        → Ana site JavaScript
├── uploads/               → Yüklenen görseller
│   ├── artists/
│   ├── songs/
│   ├── logo/
│   └── misc/
└── install/
    └── setup.sql          → Veritabanı kurulum dosyası
```

---

## ✨ Özellikler

### Ana Site
- Responsive, modern karanlık tema
- Hero bölümü (animated particles)
- Öne çıkan sanatçılar ve şarkılar
- Sanatçı arama (anlık filtre)
- YouTube modal oynatıcı (şarkı tıklama)
- İletişim formu
- 404 sayfası

### Admin Panel
- Güvenli giriş sistemi
- Dashboard (istatistikler, son aktiviteler)
- Sanatçı CRUD (foto yükleme, sosyal medya, SEO)
- Şarkı CRUD (YouTube/Spotify, kapak görseli, sıralama)
- İletişim mesajları (okundu/okunmadı)
- Site ayarları (logo, slogan, footer, hakkımızda, SEO)

---

## 🔒 Güvenlik Notları

- Upload klasöründe PHP çalışması engellendi
- PDO + prepared statements ile SQL injection koruması
- XSS koruması (htmlspecialchars)
- Oturum tabanlı kimlik doğrulama
- Canlıya geçmeden `config/database.php` şifresi güçlü seçilmeli
