<?php
    include 'db_connection.php';

    $sql = "SELECT * FROM fiyatlar"; 
    $result = $conn->query($sql);

    session_start();

    $bg_result = $conn->query("SELECT * FROM backgroundlar WHERE bolum = 'home' ORDER BY id DESC LIMIT 1");
    $bg_home = ($bg_result->num_rows > 0) ? $bg_result->fetch_assoc()['resim'] : 'uploads/default.jpg';

    $user_logged_in = isset($_SESSION['username']);

    $services_query = $conn->query("SELECT * FROM hakkimizda WHERE bolum='left-text'");
    $items_query = $conn->query("SELECT * FROM hakkimizda WHERE bolum='info'");
?>

<!DOCTYPE html>
<html>
    
    <head>
        
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <title>OffonArts.</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="apple-touch-icon" href="apple-touch-icon.png">

        <link rel="stylesheet" href="css/bootstrap.min.css">
        <link rel="stylesheet" href="css/fontAwesome.css">
        <link rel="stylesheet" href="css/hero-slider.css">
        <link rel="stylesheet" href="css/templatemo-main.css">
        <link rel="stylesheet" href="css/owl-carousel.css">

        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
        <link href="https://path-to-cocogoose-font.css" rel="stylesheet">

        <script src="js/vendor/modernizr-2.8.3-respond-1.4.2.min.js"></script>

        <style>

            .auth-buttons {
                position: absolute;
                top: 20px;
                right: 20px;
            }
            .auth-buttons a {
                margin-left: 10px;
                padding: 10px 20px;
                font-family: "Tahome" , sans-serif;
                text-decoration: none;
                color: #fff;
                background-color: #ff7d27;
                border-radius: 5px;
                cursor: pointer;
            }
            .auth-buttons a:hover {
                transition: 0.3s linear;
                background: color rgb(201, 94, 23);
            }

            .flex-container {
                display: flex; 
                flex-wrap: wrap; 
                justify-content: center; 
            }
            .item {
                margin: 20px;
                border-radius: 10px;
                padding: 1px;
                max-width: 800px;
                text-align: center;
            }
            .item img { 
                height: auto; 
                width: 100%;
                border-top-left-radius: 15px;
                border-top-right-radius: 15px;
            }
            .text-content{
                background-color: #fff;
                text-align: center;
                padding: 20px;
                border-bottom-left-radius: 15px;
                border-bottom-right-radius: 15px;
            }
            .text-content h4 {
                font-size:35px;
                margin: 5px 0;
            }
            .text-content span {
                font-size: 30px;
                color: #555;
            }
        </style>

    </head>

    <body>

        <div class="auth-buttons">
            <?php if ($user_logged_in): ?>
                <span style="color: white;"><b>Hoşgeldiniz, <?php echo htmlspecialchars($_SESSION['username']); ?>!</b></span>
                <a href="logout.php" style="margin-left: 10px; padding: 10px 20px; text-decoration: none; color: #fff; background-color: red; border-radius: 5px;"><i class="fa-solid fa-right-from-bracket"></i></a>
            <?php else: ?>
                <a href="register.php">Kayıt Ol</a>
                <a href="login.php">Giriş Yap</a>
            <?php endif; ?>
        </div>

        <div class="fixed-side-navbar">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link" href="#home"><span>Gİrİş</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#services"><span>Hakkımızda</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#portfolio"><span>Hİzmetlerİmİz</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#contact-us"><span>İletİşİm</span></a></li>
            </ul>
        </div>

        <div class="parallax-content baner-content" id="home" style="background-image: url('<?php echo $bg_home; ?>'); background-size: cover; background-position: center;">
            <div class="container">
                <div class="first-content">
                    <h1>OffonArts.</h1>
                    <span> Hikayenizde zirveye <em>sıçrayın.</em></span>
                    <div class="primary-button">
                        <a href="#services" class="zipzip">Kim Bu ZıpZıp?</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="service-content" id="services">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="left-text">
                        <?php
                            if ($services_query->num_rows > 0) {
                                while ($row = $services_query->fetch_assoc()) {
                                    if (!empty($row['baslik'])) {
                                        echo "<h4><b><i>{$row['baslik']}</i></b></h4>";
                                        echo '<div class="line-dec"></div>';
                                    }
                                    echo "<p>{$row['icYazi']}</p>";
                                }
                            }
                        ?>
                            <div class="primary-button">
                                <a href="#portfolio">Zİrveye Zıplamaya Hazır Mısın?</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="row">
                        <?php
                            if ($items_query->num_rows > 0) {
                                while ($row = $items_query->fetch_assoc()) {
                                    echo '<div class="col-md-6">';
                                    echo '<div class="service-item">';
                                    echo "<h4><b>{$row['baslik']}</b></h4>";
                                    echo '<div class="line-dec"></div>';
                                    echo "<p>{$row['icYazi']}</p>";
                                    echo '</div>';
                                    echo '</div>';
                                }
                            }
                        ?>
                        </div>
                    </div>                
                </div>
            </div>
        </div>
        
        <div class="parallax-content projects-content" id="portfolio">
            <div class="container">
                        <h2 class="portfolio-title">Hizmetlerimiz</h2>
                            <p class="portfolio-description">Markanızı ileriye taşıyan yaratıcı çözümler.</p>
                            <div class="row">
                    <div class="col-md-12">
                        <div id="owl-testimonials" class="owl-carousel owl-theme">
                                <?php
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            ?>
                                            <div class="item">
                                                <div class="testimonials-item">
                                                    <a href="<?php echo $row['resimler']; ?>" data-lightbox="image-<?php echo $row['id']; ?>">
                                                        <img src="<?php echo $row['resimler']; ?>" alt="Resim">
                                                    </a>
                                                    <div class="text-content">
                                                        <h4><?php echo $row['icerik']; ?></h4>
                                                        <span>
                                                            <b><?php echo $row['fiyatAraligi']; ?></b>
                                                            <?php if (!empty($row['zaman'])) { ?>
                                                            / <?php echo $row['zaman']; ?>
                                                            <?php } ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                    } else {
                                        echo '<p style="text-align: center;">Veri bulunamadı</p>';
                                    }
                                ?>   
                        </div>
                    </div>
                </div>
            </div>
        </div>
        

        <div class="parallax-content contact-content" id="contact-us">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <div class="contact-form">
                            <div class="row">
                                <form id="contact" action="mesaj_kaydet.php" method="post">
                                    <div id="mesajDurumu" style="display:none; margin-top:10px; padding:10px; border-radius:6px; text-align:center;"></div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <fieldset>
                                                <input name="name" type="text" class="form-control" id="name" 
                                                placeholder="Ad-Soyad" required="">
                                            </fieldset>
                                        </div>
                                        <div class="col-md-12">
                                            <fieldset>
                                                <input name="email" type="email" class="form-control" id="email" 
                                                placeholder="Mail Adresi" required="">
                                            </fieldset>
                                        </div>
                                        <div class="col-md-12">
                                            <fieldset>
                                                <textarea name="message" rows="6" class="form-control" id="message" 
                                                placeholder="Hey Zıp Zıp bize bir mesaj bırak!!" required=""></textarea>
                                            </fieldset>
                                        </div>
                                        <div class="col-md-12">
                                            <fieldset>
                                                <button type="submit" id="form-submit" class="btn">Sıçra Hemen!</button>
                                            </fieldset>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="map">

                            <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3011.5477724169823!2d28.700142967928738!3d40.991382358103955!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14caa05e7a6e9d29%3A0x617400f3f8628fde!2zxLBTVEFOQlVMIEdFTMSwxZ7EsE0gw5xOxLBWRVJTxLBURVPEsCAtIE1FU0xFSyBZw5xLU0VLT0tVTFU!5e0!3m2!1str!2str!4v1734296213345!5m2!1str!2str" width="100%" height="390" frameborder="0" style="border:0" allowfullscreen></iframe>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
        <script>window.jQuery || document.write('<script src="js/vendor/jquery-1.11.2.min.js"><\/script>')</script>
        <script src="js/vendor/bootstrap.min.js"></script>
        <script src="js/plugins.js"></script>
        <script src="js/main.js"></script>
        <script>
            function openCity(cityName) {
                var i;
                var x = document.getElementsByClassName("city");
                for (i = 0; i < x.length; i++) {
                x[i].style.display = "none";  
                }
                document.getElementById(cityName).style.display = "block";  
            }
        </script>

        <script>
            $(document).ready(function(){
            $(".fixed-side-navbar a, .primary-button a").on('click', function(event) {

                if (this.hash !== "") {
                event.preventDefault();

                var hash = this.hash;

                $('html, body').animate({
                    scrollTop: $(hash).offset().top
                }, 800, function(){
            
                    window.location.hash = hash;
                });
                }
            });
            });
        </script>
        <script>
$(document).ready(function() {
    $("#contact").on("submit", function(e) {
        e.preventDefault(); // Sayfa yenilenmesin
        var formData = $(this).serialize();

        $.ajax({
            url: "mesaj_kaydet.php",
            type: "POST",
            data: formData,
            dataType: "json",
            success: function(cevap) {
                let $durum = $("#mesajDurumu");
                if (cevap.success) {
                    $durum.html("✅ Mesaj başarıyla gönderildi!")
                          .css({ background: "#d4edda", color: "#155724", border: "1px solid #c3e6cb" });
                    $("#contact")[0].reset();
                } else {
                    $durum.html("❌ Mesaj gönderilirken hata oluştu.")
                          .css({ background: "#f8d7da", color: "#721c24", border: "1px solid #f5c6cb" });
                }
                $durum.fadeIn().delay(4000).fadeOut();
            },
            error: function() {
                $("#mesajDurumu").html("❌ Bir hata oluştu.").fadeIn().delay(4000).fadeOut();
            }
        });
    });
});
</script>

    </body>
</html>