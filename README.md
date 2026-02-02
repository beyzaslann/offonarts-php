# OffonArts – PHP Web App (Admin Panel + Authentication)


A full-stack PHP/MySQL web application that includes user authentication (register, login, password reset) and an admin panel for managing website content and file uploads. The project demonstrates backend development, database integration, and basic CMS-style management features.

### Features
- User registration and login system
- Forgot & reset password functionality
- Admin dashboard
- Content management (About, Pricing, etc.)
- File and image upload management
- Message management
- MySQL database integration

### Tech Stack
- PHP
- MySQL
- HTML / CSS / JavaScript
- Bootstrap 
- jQuery
- XAMPP (recommended for local development)

### Local Setup
1. Copy the project folder into `htdocs`
   - Example: `C:\xampp\htdocs\OffonArts`
2. Start **Apache** and **MySQL** from XAMPP
3. Create a database named: `kullanici`
4. Import `kullanici.sql` using phpMyAdmin
5. Check database credentials in:
   - `db_connection.php`
   - `admin/config.php`
6. Open in browser:
   - `http://localhost/OffonArts/`

### Notes
- The `uploads/` folder stores runtime files and can be ignored in version control.
- Designed for local development and educational purposes.


---


Kullanıcı kimlik doğrulama (kayıt, giriş, şifre sıfırlama) ve site içeriklerini yönetmek için bir admin panel içeren PHP/MySQL tabanlı bir web uygulamasıdır. Proje; backend geliştirme, veritabanı entegrasyonu ve basit bir içerik yönetim sistemi (CMS) mantığını göstermektedir.

### Özellikler
- Kullanıcı kayıt ve giriş sistemi
- Şifremi unuttum / şifre sıfırlama
- Admin kontrol paneli
- İçerik yönetimi (Hakkımızda, Fiyatlar vb.)
- Dosya ve görsel yükleme yönetimi
- Mesaj yönetimi
- MySQL veritabanı bağlantısı

### Kullanılan Teknolojiler
- PHP
- MySQL
- HTML / CSS / JavaScript
- Bootstrap
- jQuery
- XAMPP (yerel geliştirme için önerilir)

### Kurulum
1. Proje klasörünü `htdocs` içine kopyalayın
   - Örn: `C:\xampp\htdocs\OffonArts`
2. XAMPP üzerinden **Apache** ve **MySQL** başlatın
3. `kullanici` adında bir veritabanı oluşturun
4. `kullanici.sql` dosyasını phpMyAdmin ile içe aktarın
5. Veritabanı bilgilerini kontrol edin:
   - `db_connection.php`
   - `admin/config.php`
6. Tarayıcıdan açın:
   - `http://localhost/OffonArts/`

### Notlar
- `uploads/` klasörü çalışma sırasında oluşan dosyaları tutar, Git’e eklenmeyebilir.
- Eğitim ve yerel geliştirme amaçlı hazırlanmıştır.
