-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 25 May 2025, 18:27:18
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

CREATE DATABASE kullanici;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `kullanici`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `backgroundlar`
--

CREATE TABLE `backgroundlar` (
  `id` int(11) NOT NULL,
  `bolum` varchar(100) DEFAULT NULL,
  `resim` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `backgroundlar`
--

INSERT INTO `backgroundlar` (`id`, `bolum`, `resim`) VALUES
(1, 'home', 'uploads/1748118247_1st-section.jpg'),
(3, 'portfolio', 'uploads/1748176465_2nd-section.jpg');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `fiyatlar`
--

CREATE TABLE `fiyatlar` (
  `id` int(11) NOT NULL,
  `icerik` varchar(100) NOT NULL,
  `fiyatAraligi` varchar(50) NOT NULL,
  `zaman` varchar(50) NOT NULL,
  `resimler` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `fiyatlar`
--

INSERT INTO `fiyatlar` (`id`, `icerik`, `fiyatAraligi`, `zaman`, `resimler`) VALUES
(1, 'Reklam Kampanyası Yönetimi', '5.000 - 15.000 ₺', 'Ay', 'img\\1item.jpg'),
(2, 'Sosyal Medya Yönetimi', '3.000 - 7.000 ₺', 'Ay', 'img\\2item.jpg'),
(3, 'Video Prodüksiyon ve Montaj', '10.000 - 30.000 ₺', '', 'img\\3item.jpg'),
(4, 'Web Tasarım ve Geliştirme', '7.000 - 25.000 ₺', '', 'img\\4item.jpg'),
(5, 'Pazar Araştırması ve Analiz', '6.000 - 17.000 ₺', '', 'img\\5item.jpg'),
(6, 'Influncer Pazarlama', '5.000 - 12.000 ₺', '', 'img\\6item.jpg'),
(7, 'E-mail Pazarlama', '3.000 - 15.000 ₺', 'Kampanya', 'img\\7item.jpg'),
(8, 'Google Ads Yönetimi', '9.750 - 19.500 ₺', 'Ay', 'img\\8item.jpg'),
(9, 'SEO Hizmetleri', '8.250 - 17.500 ₺', 'Ay', 'img\\9item.jpg'),
(10, 'İçerik Üretimi (Post ve Video)', '500 - 2.000 ₺', 'İçerik', 'img\\10item.jpg'),
(11, 'Sosyal Medya Raporlama', '1.000 - 3.000', 'Ay', 'img\\11item.jpg'),
(12, 'Kurumsal Kimlik Tasarımı', '10.000 - 40.000 ₺', 'Proje Bazlı', 'img\\12item.jpg'),
(13, 'Logo Tasarımı', '1.200 - 4.500 ₺', '', 'img\\13item.jpg'),
(14, 'Broşür / Katalog Tasarımı', '2.000 - 15.000 ₺', 'Proje Bazlı', 'img\\14item.jpg'),
(15, 'Drone Çekimi', '5.000 - 20.000 ₺', 'Proje Bazlı', 'img\\15item.jpg'),
(16, 'Bakım Hizmeti (Web)', '6.750 - 14.750 ₺', 'Ay', 'img\\16item.jpg'),
(17, 'PR ve Medya Yönetimi', '10.000 - 50.000 ₺', 'Kampanya', 'img\\17item.jpg'),
(18, '2D ve 3D Animasyon', '10000₺ - 100000₺', 'Proje Bazlı', 'uploads/1748116207_18item.jpg');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `hakkimizda`
--

CREATE TABLE `hakkimizda` (
  `id` int(11) NOT NULL,
  `bolum` varchar(50) NOT NULL,
  `baslik` varchar(255) DEFAULT NULL,
  `icYazi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `hakkimizda`
--

INSERT INTO `hakkimizda` (`id`, `bolum`, `baslik`, `icYazi`) VALUES
(1, 'left-text', 'Biraz bizden bahsedelim', '🐇 <b>\"Offonarts. ile Güçlü Sıçrayışlarla Reklam Dünyasında İz Bırakın!\"</b>'),
(2, 'left-text', NULL, 'Offonarts, markanızı bir adım öne taşıyacak yaratıcı çözümler sunar: <br><br><b>🎥Reklam ve Çekim:</b><br> Hayal ettiğiniz fikri gerçeğe dönüştüren video prodüksiyonları, profesyonel çekimler ve etkileyici hikaye anlatımıyla, izleyicilerinizin ilgisini yakalıyoruz.<br><br><b>🎬Video Montaj:</b><br> Detaylarda ustayız! Görselleri, müzikle ve mesajla harmanlayarak unutulmaz videolar oluşturuyoruz. Hızlı, akıcı ve etkileyici montajlarımız, markanızı izleyenlerin zihnine kazıyor.<br><br><b>📱Sosyal Medya Yönetimi:</b><br> Dijital dünyada iz bırakmak için buradayız! Stratejik içerik planlama, özgün paylaşımlar ve sonuç odaklı kampanyalarla sosyal medya hesaplarınızı hedef kitlenizle buluşturuyoruz.'),
(3, 'info', 'Kim Bu Zıp Zıp?', '\"Offonarts, hızla ilerleyen, yaratıcı fikirlerle dolu bir ajans. Her projede, tavşan hızında çözümler sunuyor ve sizinle birlikte büyüyerek başarıya zıplıyoruz.\"'),
(4, 'info', 'Hedefte Hep İlk Sıçrama!', '\"Vizyonumuz, markanızı dijital dünyada hızlıca zirveye taşımak. Yaratıcı çözümlerle her adımda iz bırakıyor, sizinle aynı hızda sıçrayarak büyüyoruz.\"'),
(5, 'info', 'Sıçrayarak Fark Yaratan Değerlerimiz', '<b>Yaratıcılık:</b> \"Her projede özgün, sınırları zorlayan fikirler üretiriz.\"<br><br><b>Hız:</b> \"Tavşan gibi çevik hareket eder, her projeyi hızla sonuca ulaştırırız.\"<br><br><b>Özen:</b> \"Her işimizi tıpkı bir tavşanın patilerine verdiği özen gibi titizlikle ele alırız.\"<br><br><b>Bağlılık:</b> \"Müşterilerimizi yalnızca iş ortakları olarak değil, ailemizin bir parçası olarak görürüz.\"'),
(6, 'info', 'Patili Ekibimiz', '\"Offonarts, yaratıcı zihinlerin ve tutkulu ruhların birleşiminden oluşan bir ekipten oluşuyor. Her birimiz kendi alanında uzmanlaşmış, fakat asıl gücümüz, birbirimize olan güvenimiz ve paylaştığımız tutkumuzdur. İşimize duyduğumuz sevgiyi her projede hissediyorsunuz; çünkü her biri için kalpten çalışıyor, her adımda markanızı daha yukarıya taşımak için çaba sarf ediyoruz. Ama aynı zamanda her projeye olan bağlılığımız, duyduğumuz saygıyı ve özeni gösterir. Birlikte çalıştıkça, her projede daha da gelişiyoruz. Patili ekibimizle bir adım öteye taşıyalım!\" ');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `mesajlar`
--

CREATE TABLE `mesajlar` (
  `id` int(11) NOT NULL,
  `kullanici_adi` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `kullanici_mesaji` text NOT NULL,
  `tarih` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `mesajlar`
--

INSERT INTO `mesajlar` (`id`, `kullanici_adi`, `email`, `kullanici_mesaji`, `tarih`) VALUES
(6, 'Ali Vural', 'ali.vural@example.com', 'Merhaba, sitenizi çok beğendim. Daha fazla içerik bekliyorum!', '2025-05-25 14:12:03'),
(7, 'Zeynep Karaca', 'zeynep.k@example.com', 'İletişim formunuz çok güzel çalışıyor. Teşekkür ederim.', '2025-05-25 14:12:03'),
(8, 'Ahmet Tuncel', 'ahmet.t@example.com', 'Fotoğraf fiyatlarınızı öğrenmek istiyorum.', '2025-05-25 14:12:03'),
(9, 'Elif Yılmaz', 'elif.yilmaz@example.com', 'Randevu nasıl alabilirim? Yardımcı olur musunuz?', '2025-05-25 14:12:03'),
(10, 'Mert Çelik', 'mertc@example.com', 'İşinize hayran kaldım. Harika portfolyonuz var!', '2025-05-25 14:12:03'),
(11, 'Ayşe Demir', 'ayse.d@example.com', 'Sitenizi gezmek çok keyifliydi.', '2025-05-25 14:12:03'),
(12, 'Burak Şahin', 'buraksahin@example.com', 'Yeni projeler ne zaman geliyor acaba?', '2025-05-25 14:12:03'),
(13, 'Melis Erdem', 'melis.erdem@example.com', 'Arka plan görselleriniz çok etkileyici.', '2025-05-25 14:12:03'),
(14, 'Onur Kaya', 'onurkaya@example.com', 'Bazı butonlar mobilde çalışmıyor, inceleyebilir misiniz?', '2025-05-25 14:12:03'),
(15, 'Selin Aydın', 'selinaydin@example.com', 'İletişim kısmına animasyon ekleseniz süper olur.', '2025-05-25 14:12:03'),
(16, 'Tuna Arslan', 'tuna.arslan@example.com', 'Web tasarım hizmeti almayı düşünüyorum.', '2025-05-25 14:12:03'),
(17, 'Fatma Güneş', 'fatma.g@example.com', 'Anasayfanızdaki kaydırmalı efekt çok hoşuma gitti.', '2025-05-25 14:12:03'),
(18, 'Ege Korkmaz', 'ege.k@example.com', 'Site genel olarak hızlı çalışıyor, tebrikler!', '2025-05-25 14:12:03'),
(19, 'Ceyda Aksoy', 'ceyda.aksoy@example.com', 'Sizi sosyal medyada da görmek isteriz.', '2025-05-25 14:12:03'),
(20, 'Umut Bayraktar', 'umut.b@example.com', 'Projelerinizin detaylarını öğrenebilir miyim?', '2025-05-25 14:12:03'),
(21, 'Gizem Sarı', 'gizem.s@example.com', 'Dark mode özelliği çok başarılı olmuş.', '2025-05-25 14:12:03'),
(22, 'Kerem Yıldız', 'kerem.y@example.com', 'Giriş ekranı animasyonunu çok beğendim.', '2025-05-25 14:12:03'),
(23, 'Büşra Toprak', 'busra.t@example.com', 'Fiyatlar sekmesi çok sade ve anlaşılır.', '2025-05-25 14:12:03'),
(24, 'Okan Öztürk', 'okan.ozturk@example.com', 'Ekibinize nasıl katılabilirim?', '2025-05-25 14:12:03'),
(25, 'Nazlı Güven', 'nazlig@example.com', 'Form gönderimi sonrasında bir bildirim çıksa iyi olurdu.', '2025-05-25 14:12:03'),
(26, 'emr', 'emr@gmail.com', 'naber kanka', '2025-05-25 15:24:27'),
(27, 'emr', 'emr@gmail.com', 'zıpzıp naber', '2025-05-25 16:26:00');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `reset_token`, `reset_token_expiry`) VALUES
(5, 'efe', '$2y$10$rQedxn55MJPDpea.ypIssez4a4Rv2YkAjExE3EMUPchWAea5X3udu', 'efe@gmail.com', NULL, NULL),
(6, 'efee', 'efee', 'efee@gmail.com', NULL, NULL),
(7, 'efem', 'efem1234', 'efem@gmail.com', NULL, NULL),
(9, 'admin', '1234', 'admin@gmail.com', NULL, NULL),
(10, 'efemmkartal', 'efe123', 'efekart@gmail.com', NULL, NULL),
(12, 'emr', 'emr123', 'emr@gmail.com', NULL, NULL),
(13, 'emrk', 'efe123', 'emrk@gmail.com', NULL, NULL);

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `backgroundlar`
--
ALTER TABLE `backgroundlar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `fiyatlar`
--
ALTER TABLE `fiyatlar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `hakkimizda`
--
ALTER TABLE `hakkimizda`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `mesajlar`
--
ALTER TABLE `mesajlar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `backgroundlar`
--
ALTER TABLE `backgroundlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `fiyatlar`
--
ALTER TABLE `fiyatlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Tablo için AUTO_INCREMENT değeri `hakkimizda`
--
ALTER TABLE `hakkimizda`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Tablo için AUTO_INCREMENT değeri `mesajlar`
--
ALTER TABLE `mesajlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Tablo için AUTO_INCREMENT değeri `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
