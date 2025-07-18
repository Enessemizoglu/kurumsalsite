<?php
// lib/fonksiyon.php

// 1) Genel PDO bağlantısı
try {
    $baglanti = new PDO(
        "mysql:host=localhost;dbname=kurumsal;charset=utf8",
        "root",
        ""
    );
    $baglanti->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}




// 2) Kurumsal ayarları çeken sınıf
class kurumsal {
    public $normaltitle,
           $metatitle,
           $metadesc,
           $metakey,
           $metaout,
           $metaown,
           $metacopy,
           $telno,
           $mailadres,
           $normaladres,
           $slogan,
           $logoyazi,
           $twit,
           $face,
           $ints,
           $filobaslik,
           $refensbaslik,
           $referansbaslik,
           $yorumbaslik,
           $iletisimbaslik,
           $hizmetlerbaslik;

    public function __construct() {
        try {
            $db = new PDO(
                "mysql:host=localhost;dbname=kurumsal;charset=utf8",
                "root",
                ""
            );
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Kurumsal sınıfı DB hatası: " . $e->getMessage());
        }

        $stmt = $db->prepare("SELECT * FROM ayarlar LIMIT 1");
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->normaltitle  = $row["title"];
        $this->metatitle    = $row["metatitle"];
        $this->metadesc     = $row["metadesc"];
        $this->metakey      = $row["metakey"];
        $this->metaout      = $row["metaauthor"];
        $this->metaown      = $row["metaowner"];
        $this->metacopy     = $row["metacopy"];
        $this->logoyazi     = $row["logoyazisi"];
        $this->twit         = $row["twit"];
        $this->face         = $row["face"];
        $this->ints         = $row["insts"];
        $this->telno        = $row["telefonno"];
        $this->mailadres    = $row["mailadres"];
        $this->normaladres  = $row["adres"];
        $this->filobaslik       = $row["filobaslik"];
        $this->yorumbaslik       = $row["yorumbaslik"];
        $this->referansbaslik       = $row["referansbaslik"];
        $this->iletisimbaslik       = $row["iletisimbaslik"];
        $this->slogan       = $row["slogan"];
        $this->hizmetlerbaslik      = $row["hizmetlerbaslik"];
        
    }

    // Intro resimlerini listeleyen metod
    public function introbak($baglanti) {
        $introal = $baglanti->prepare("SELECT * FROM intro");
        $introal->execute();

        while ($sonucum = $introal->fetch(PDO::FETCH_ASSOC)) {
            // Her satır için bir carousel item div'i üretiyoruz:
            echo '<div class="item" style="background-image:url(\'img/carousel/'
                 . htmlspecialchars($sonucum["resimyol"], ENT_QUOTES, 'UTF-8')
                 . '\');"></div>';
        }
    }

    // Hakkımızda bölümü için metod
    public function hakkimizda($baglanti) {
        $introal = $baglanti->prepare("SELECT * FROM hakkimizda");
        $introal->execute();

        $sonucum = $introal->fetch(); 
            // Her satır için bir carousel item div'i üretiyoruz:
            echo '		<div class="row">
            
            <div class="col-lg-6 hakkimizda-img">
            <img src="'.$sonucum["resim"] .'"  alt="'.$sonucum ["resim"] .' -hakkında"/>
            
            </div> 
            
            
            
            <div class="col-lg-6 content">
            <h2>'.$sonucum["baslik"].'</h2>
            <h3> '.$sonucum["icerik"].'</h3>
          
            
            
            </div>

     </div>';
        
    }



public function hizmetler($baglanti) {
        $introal = $baglanti->prepare("SELECT * FROM hizmetler");
        $introal->execute();

        
           echo '<div class="section-header">
    <h2>HİZMETLERİMİZ</h2>
    <p>';
echo $this->hizmetlerbaslik;
echo '</p>
</div>

<div class="row">';

while ($sonucum = $introal->fetch(PDO::FETCH_ASSOC)):
    echo '<div class="col-lg-6">
            <div class="box wow fadeInTop">
                <div class="icon"><i class="fa fa-certificate"></i></div>
                <h4 class="title"><a href="#">'
                    . $sonucum["baslik"] .
                '</a></h4>
                <p class="description">'
                    . $sonucum["icerik"] .
                '</p>
            </div>
          </div>';
endwhile;

echo '</div>';

    }

    // Referanslar bölümü için metod
    public function referanslar($baglanti) {
        $refal = $baglanti->prepare("SELECT * FROM referanslar");
        $refal->execute();

        while ($sonucum = $refal->fetch(PDO::FETCH_ASSOC)) {
            echo '<img src="' . htmlspecialchars($sonucum["resimyol"], ENT_QUOTES, 'UTF-8') . '" alt="Referans" />';
        }
    }

 public function filomuz($baglanti) {
    // Veritabanından araç verilerini çek
    $stmt = $baglanti->prepare("SELECT * FROM filomuz");
    $stmt->execute();

    // Bölüm başlığı
    echo '<div class="container">
            <div class="section-header">
              <h2>Araçlarımız</h2>
              <p>' 
              . htmlspecialchars($this->filobaslik, ENT_QUOTES) 
              . '</p>
            </div>
          </div>
          <div class="container-fluid">
            <div class="row no-gutters">';

    // Her bir aracı listele
    while ($sonucum = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $arac_id = isset($sonucum["id"]) ? intval($sonucum["id"]) : 0;
        echo '<div class="col-lg-3 col-md-4">
                <div class="filo-item wow fadeInUp">
                  <a href="' . htmlspecialchars($sonucum["resimyol"], ENT_QUOTES) 
                     . '" class="filo-popup">
                    <img src="' . htmlspecialchars($sonucum["resimyol"], ENT_QUOTES) 
                       . '" alt="Araç-' . $arac_id . '" />
                    <div class="filo-overlay"></div>
                  </a>
                </div>
              </div>';
    }

    // Container kapanışı
    echo '    </div>
          </div>';
}

    // Yorumlar bölümü için metod
    public function yorumlar($baglanti) {
        $yorumal = $baglanti->prepare("SELECT * FROM yorumlar");
        $yorumal->execute();

        echo '<div class="container">
                <div class="section-header">
                  <h2>Müşteri Yorumları</h2>
                  <p>' . htmlspecialchars($this->yorumbaslik ?? '', ENT_QUOTES) . '</p>
                </div>
                <div class="owl-carousel testimonials-carousel">';

        while ($sonucum = $yorumal->fetch(PDO::FETCH_ASSOC)) {
            $yorum_metni = $sonucum["icerik"] ?? '';
            $yorum_isim = $sonucum["isim"] ?? 'İsim';
            $yorum_resim = 'img/yorum.jpg'; // Varsayılan resim
            
            echo '<div class="testimonial-item">
                    <p>
                      <img src="img/sol.png" class="quote-sign-left" />
                      ' . htmlspecialchars($yorum_metni, ENT_QUOTES) . '
                      <img src="img/sag.png" class="quote-sign-right" />
                    </p>
                    <img src="' . htmlspecialchars($yorum_resim, ENT_QUOTES) . '" class="testimonial-img" alt="' . htmlspecialchars($yorum_isim, ENT_QUOTES) . '" />
                    <h3>' . htmlspecialchars($yorum_isim, ENT_QUOTES) . '</h3>
                  </div>';
        }

        echo '</div>
              </div>';
    }

       
    }
   
   
?>