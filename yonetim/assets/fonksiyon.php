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

class yonetim {

    function sorgum($vt,$sorgu,$tercih=0){
        $al = $vt->prepare($sorgu);
        $al->execute();
        if($tercih=="1") {
            return $al->fetch();
        } elseif($tercih=="2") {
            return $al;
        }
    }

    public function siteayar($baglanti) {
       $sonuc=$this->sorgum($baglanti,"select * from ayarlar",1);
       if($_POST) {     
        $update = $baglanti->prepare("UPDATE ayarlar SET title=?, metatitle=?, metadesc=?, metakey=?, metaauthor=?, metaowner=?, metacopy=?, logoyazisi=?, twit=?, face=?, insts=?, telefonno=?, adres=?, mailadres=?, slogan=?, referansbaslik=?, filobaslik=?, iletisimbaslik=?, yorumbaslik=?");
        $update->execute([$_POST["title"], $_POST["metatitle"], $_POST["metadesc"], $_POST["metakey"], $_POST["metaaut"], $_POST["metaown"], $_POST["metacopy"], $_POST["logoyazisi"], $_POST["twit"], $_POST["face"], $_POST["insts"], $_POST["telefonno"], $_POST["adres"], $_POST["mailadres"], $_POST["slogan"], $_POST["referansbaslik"], $_POST["filobaslik"], $_POST["iletisimbaslik"], $_POST["yorumbaslik"]]);
        echo '<div class="alert alert-success">Güncellendi!</div>';
       } else {
        ?>
        <form action = "control.php?sayfa=siteayar" method="post">
                     
                    <div class="row">
  <div class="col-lg-10 mx-auto mt-2 ">
    <h3 class="text-info">SİTE AYARLARI</h3>
  </div>

  <div class="col-lg-7 mx-auto mt-2 border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">Title</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="title" class="form-control" value="<?php  echo $sonuc["title"]; ?>"/>
      </div>
    </div>
  </div>
  <!-- ******************* -->  
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont"> Meta Title</span>
      </div>
      <div class="col-lg-8 p-2  ">
       <input type="text" name="metatitle" class="form-control" value="<?php  echo $sonuc["metatitle"]; ?>" />
      </div>
    </div>
  </div>

 <!-- ******************* -->

  <!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">Sayfa Açıklama</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="metadesc" class="form-control" value="<?php  echo $sonuc["metadesc"]; ?>" />
      </div>
    </div>
  </div>

 <!-- ******************* -->

  <!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">Anahtar Sözcükler</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="metakey" class="form-control" value="<?php  echo $sonuc["metakey"]; ?>" />
      </div>
    </div>
  </div>

 <!-- ******************* -->

  <!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">Yapımcı</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="metaaut" class="form-control" value="<?php  echo $sonuc["metaauthor"]; ?>"/>
      </div>
    </div>
  </div>

 <!-- ******************* -->

  <!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">Firma</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="metaown" class="form-control" value="<?php  echo $sonuc["metaowner"]; ?>" />
      </div>
    </div>
  </div>

 <!-- ******************* -->

  <!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">Copyright</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="metacopy" class="form-control" value="<?php  echo $sonuc["metacopy"]; ?>" />
      </div>
    </div>
  </div>

 <!-- ******************* -->

  <!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">Logo Yazısı</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="logoyazisi" class="form-control" value="<?php  echo $sonuc["logoyazisi"]; ?>"/>
      </div>
    </div>
  </div>

 <!-- ******************* -->

  <!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">Twitter</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="twit" class="form-control" value="<?php  echo $sonuc["twit"]; ?>" />
      </div>
    </div>
  </div>

 <!-- ******************* -->

<!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">Facebook</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="face" class="form-control" value="<?php  echo $sonuc["face"]; ?>" />
      </div>
    </div>
  </div>

 <!-- ******************* -->

<!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">instagram</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="insts" class="form-control" value="<?php  echo $sonuc["insts"]; ?>" />
      </div>
    </div>
  </div>

 <!-- ******************* -->

<!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">Telefon Numarası</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="telefonno" class="form-control" value="<?php  echo $sonuc["telefonno"]; ?>" />
      </div>
    </div>
  </div>

 <!-- ******************* -->

<!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">Adres</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="adres" class="form-control" value="<?php  echo $sonuc["adres"]; ?>"/>
      </div>
    </div>
  </div>

 <!-- ******************* -->

<!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">Mail Adres</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="mailadres" class="form-control" value="<?php  echo $sonuc["mailadres"]; ?>"/>
      </div>
    </div>
  </div>

 <!-- ******************* -->

<!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">Slogan </span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="slogan" class="form-control" value="<?php  echo $sonuc["slogan"]; ?>"/>
      </div>
    </div>
  </div>

 <!-- ******************* -->

<!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">referans Başlık</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="referansbaslik" class="form-control" value="<?php  echo $sonuc["referansbaslik"]; ?>"/>
      </div>
    </div>
  </div>

 <!-- ******************* -->

<!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">Filo Başlık</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="filobaslik" class="form-control" value="<?php  echo $sonuc["filobaslik"]; ?>"/>
      </div>
    </div>
  </div>

 <!-- ******************* -->

 <!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">iletişim Başlık</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="iletisimbaslik" class="form-control" value="<?php  echo $sonuc["iletisimbaslik"]; ?>"/>
      </div>
    </div>
  </div>

 <!-- ******************* --><!-- ******************* -->
<div class="col-lg-7 mx-auto  border">
    <div class="row">
      <div class="col-lg-4 border-right p-2 text-left">
        <span id="siteayarfont">Yorum Başlık</span>
      </div>
      <div class="col-lg-8 p-2  ">
        <input type="text" name="yorumbaslik" class="form-control" value="<?php  echo $sonuc["yorumbaslik"]; ?>"/>
      </div>
    </div>
  </div>

 <!-- ******************* -->
<div class="col-lg-10 mx-auto mt-2 border-bottom">
    <input type="submit" name="buton" class="btn btn-rounded  btn-info  m-1" value="GÜNCELLE"/>
  </div>
   </div>
       </form>
        <?php
       }
    }

    public function kuladial($baglanti) {
        if (isset($_COOKIE["kulbilgi"])) {
            $cookid = $_COOKIE["kulbilgi"];
            $cozduk = $this->coz($cookid);
            $sorgusonuc = $this->sorgum($baglanti, "SELECT * FROM yonetim WHERE id = $cozduk", 1);
            return $sorgusonuc["kulad"];
        }
        return "Kullanıcı";
    }

   public function sifrele($veri) {
    return base64_encode(gzdeflate(gzcompress(serialize($veri))));
}

 public function coz($veri) {
    return(unserialize(gzuncompress(gzinflate(base64_decode($veri)))));
}

    public function giriskontrol($kulad,$sifre,$baglanti) {
        $sifrelihal=md5(sha1(md5($sifre)));
        $sor=$baglanti->prepare("select * from yonetim where kulad='$kulad' and sifre='$sifrelihal'");
        $sor->execute();
       
        if ($sor->rowCount()==0) {
            echo '<div class="alert alert-danger mt-5 col-md-5 mx-auto">BİLGİLER HATALI !</div>';
            header("refresh:2;url=index.php");
        }
        else {
           $gelendeger=$sor->fetch();
           $id=$this->sifrele($gelendeger["id"]);
            setcookie("kulbilgi",$id,time() + 60*60*24);
            $sor=$baglanti->prepare("update yonetim set aktif=1 where kulad='$kulad' and sifre='$sifrelihal'");
            $sor->execute();
            echo '<div class="alert alert-info mt-5 col-md-5 mx-auto">Giriş Yapiliyor</div>';
            echo '<script>setTimeout(function(){ window.location.href="control.php"; }, 2000);</script>';
            header("refresh:2;url=control.php");
            
            // cookie
            
        }
    }

    public function cikis($baglanti) {
        if (isset($_COOKIE["kulbilgi"])) {
            $cookid = $_COOKIE["kulbilgi"];
            $cozduk = $this->coz($cookid);
            $this->sorgum($baglanti,"update yonetim set aktif=0 where id=$cozduk",0);
            setcookie("kulbilgi",$cookid,time() - 5);
        }
        echo '<div class="alert alert-info mt-5 col-md-5 mx-auto">Çıkış Yapılıyor</div>';
        echo '<script>setTimeout(function(){ window.location.href="index.php"; }, 2000);</script>';
        header("refresh:2;url=index.php");
    }

    public function kontrolet($sayfa) {
        if (isset($_COOKIE["kulbilgi"])) :
            if ($sayfa == "ind") : 
                header("Location:control.php"); 
                exit();
            endif;
        else :
            if ($sayfa == "cot") : 
                header("Location:index.php"); 
                exit();
            endif;
        endif;
    }

    function introayar($vt) {

   echo '<div class="row text-center">
  <div class="col-lg-12 border-bottom"><h3 class="float-left mt-3 text-info">İNTRO RESİMLERİ</h3>
  <a href="control.php?sayfa=introresimekle" class="float-right btn btn-success m-2 ">+</a></div>';
  


    $introbilgiler = self::sorgum($vt,"select * from intro",2);

    while ($sonbilgi = $introbilgiler->fetch(PDO::FETCH_ASSOC)) :

       echo '<div class="col-lg-4">

        <div class="row border border-light p-1 m-1">
            <div class="col-lg-12">
                <img src="../'.$sonbilgi["resimyol"].'">
            </div>

         <div class="col-lg-6 text-right">
                <a href="control.php?sayfa=introresimguncelle&id='.$sonbilgi["id"].'" class="fa fa-edit m-2 text-success" style="font-size:25px;"></a>
      </div>

   <div class="col-lg-6 text-left">
                <a href="control.php?sayfa=introresimsil&id='.$sonbilgi["id"].'" class="fa fa-close m-2 text-danger" style="font-size:25px;"></a>
            </div>

        </div>

      </div>';


    endwhile;
    echo  ' </div>';


}

function introresimekleme($vt) {
    // POST gelmişse hata/başarı mesajını belirleyecek:
    $mesaj      = '';
    $mesajTipi  = 'warning'; // warning (sarı) veya success (yeşil)

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (empty($_FILES['dosya']['name'])) {
            $mesaj = 'Dosya yüklenmedi. Boş olamaz.';
            header("refresh:2,url=control.php?sayfa=introresimekle");  

        }
        elseif ($_FILES['dosya']['size'] > 5 * 1024 * 1024) {
            $mesaj = 'Dosya boyutu çok fazla. (Maks: 5 MB)';
            header("refresh:2,url=control.php?sayfa=introresimekle");  

        }
        else {
            $izinli = ['image/png','image/jpeg'];
            if (!in_array($_FILES['dosya']['type'], $izinli)) {
                $mesaj = 'Sadece JPG ve PNG uzantılarına izin verilir.';
                header("refresh:2,url=control.php?sayfa=introresimekle");  

            } else {
                // Dosya taşı ve veritabanına kaydet
                $hedef   = '../img/carousel/'.basename($_FILES['dosya']['name']);
                if (move_uploaded_file($_FILES['dosya']['tmp_name'], $hedef)) {
                    $kisaYol = str_replace('../','',$hedef);
                    $stmt    = $vt->prepare("INSERT INTO intro(resimyol) VALUES(?)");
                    $stmt->execute([$kisaYol]);
                    $mesaj     = 'Resim başarıyla yüklendi.';
                    $mesajTipi = 'success';
                } else {
                    $mesaj = 'Dosya taşınamadı. İzinleri kontrol edin.';
                }
            }
        }
    }
?>
    <div class="col-lg-4 mx-auto mt-4">
      <div class="card card-bordered">
        <div class="card-body">

          <?php if ($mesaj): ?>
            <div class="alert alert-<?php echo $mesajTipi?> py-1 px-2 small mb-3 rounded">
              <?php echo htmlspecialchars($mesaj, ENT_QUOTES) ?>
            </div>
          <?php endif; ?>

          <h5 class="title border-bottom mb-3">Intro resim yükleme formu</h5>
          <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group mb-2">
              <input type="file" name="dosya" class="form-control-file"/>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-sm">YÜKLE</button>
          </form>

          <hr class="my-3"/>

          <p class="small text-muted mb-0">
            * İzin verilen formatlar: jpg, png<br/>
            * Maksimum boyut: 5 MB
          </p>

        </div>
      </div>
    </div>
<?php
}

//intro resim silme
function introsil($vt) {

  $introid=$_GET["id"];

  $verial=self::sorgum($vt,"select * from intro where id=$introid",1);

  echo '<div class="row text-center">
  <div class="col-lg-12">
  ';

  //dosyayı silme işlemi
  unlink("../".$verial["resimyol"]);

  //veritabanı veri silme
  self::sorgum($vt,"delete from intro where id=$introid",0);
  
echo '<div class="alert alert-success mt-1">DOSYA BAŞARIYLA SİLİNDİ.</div>';
  echo '</div></div>';

  header("refresh:2,url=control.php?sayfa=introayar");
}



function introresimguncelleme($vt){

  $gelintroid=$_GET["id"];

  echo '<div class="row text-center">
  <div class="col-lg-12">
  ';

  if ($_POST) :

    $formdangelenid=$_POST["introid"];

    if ( $_FILES["dosya"]["name"]=="") :

      echo '<div class="alert alert-danger mt-1">Dosya Yüklenmedi. Boş Olamaz</div>';
      header("refresh:2,url=control.php?sayfa=introayar");  

      else://boş değilse

      if ( $_FILES["dosya"]["size"]> (1024*1024*5)) :

        echo '<div class="alert alert-danger mt-1">Dosya boyutu çok fazla</div>';
        header("refresh:2,url=control.php?sayfa=introayar");

        else://boyutta bir problem yok ise

        $izinverilen=array("image/png","image/jpeg");

        if (!in_array ($_FILES["dosya"]["type"],$izinverilen)) :

          echo '<div class="alert alert-danger mt-1">İzin verilen uzantı değil.</div>';
          header("refresh:2,url=control.php?sayfa=introayar");

          else://artık herşey tamam


          //db den mevcut veriyi çektik ve dosyayı sildik.
          $resimyolunabak=self::sorgum($vt,"select * from intro where id=$gelintroid",1);
          $dbgelenyol='../'.$resimyolunabak["resimyol"];
          unlink($dbgelenyol);
          //db den mevcut veriyi çektik ve dosyayı sildik.


          $dosyaminyolu='../img/carousel/'.$_FILES["dosya"]["name"];
          move_uploaded_file($_FILES["dosya"]["tmp_name"], $dosyaminyolu);


          $dosyaminyolu2=str_replace('../','',$dosyaminyolu);
          self::sorgum($vt,"update intro set resimyol='$dosyaminyolu2' where id=$gelintroid",0);


          echo '<div class="alert alert-success mt-1">DOSYA BAŞARIYLA GÜNCELLENDİ.</div>';
          header("refresh:2,url=control.php?sayfa=introayar");

                


        endif;

      endif;

    endif;

  else:
    ?>

    <div class="col-lg-4 mx-auto mt-2">
      <div class="card card-bordered">
        <div class="card-body">
          <h5 class="title border-bottom">RESİM GÜNCELLEME FORMU</h5>
          <form action="" method="post" enctype="multipart/form-data">
            <p class="card-text"><input type="file" name="dosya" /></p>
            <p class="card-text"><input type="hidden" name="introid" value="<?php echo $gelintroid; ?>" /></p>
            <input type="submit" name="buton" value="YÜKLE" class="btn btn-primary mb-1" /> 
          </form>

          <p class="card-text text-left text-danger border-top">
          * izin verilen formatlar : jgp-png <br/>
          * izin verilen max.boyut : 5 MB
        </p>

      </div>
    </div>
  </div>

    <?php

  endif;

  echo '</div></div></div>';

}




//--------------------İNTRO-----------------------

//----------------------ARAÇ FİLOSU------------------------

function filoayar($vt){

  echo '<div class="row text-center">
  <div class="col-lg-12 border-bottom"><h3 class="float-left mt-3 text-info">FİLO RESİMLERİ</h3>
  <a href="control.php?sayfa=filoayarekle" class="float-right btn btn-success m-2 ">+</a></div>';
  
  $introbilgiler=self::sorgum($vt,"select * from filomuz",2);

  while ($sonbilgi=$introbilgiler->fetch(PDO::FETCH_ASSOC)) :

    echo '<div class="col-lg-4">

    <div class="row border border-light p-1 m-1">
    <div class="col-lg-12">
    <img src="../'.$sonbilgi["resimyol"].'">
    </div>

    <div class="col-lg-6 text-right">
    <a href="control.php?sayfa=filoayarguncelleme&id='.$sonbilgi["id"].'" class="fa fa-edit m-2 text-success" style="font-size:25px;"></a>
    </div>

    <div class="col-lg-6 text-left">
    <a href="control.php?sayfa=filoayarsil&id='.$sonbilgi["id"].'" class="fa fa-close m-2 text-danger" style="font-size:25px;"></a>
    </div>

    </div>
</div>';

  endwhile;

  echo '</div>';

}//Mevcut introlar getiriliyor.
//intro resim ekleme
function filoayarekle($vt){

  echo '<div class="row text-center">
  <div class="col-lg-12">
  ';

  if ($_POST) :

    if ( $_FILES["dosya"]["name"]=="") :

      echo '<div class="alert alert-danger mt-1">Dosya Yüklenmedi. Boş Olamaz</div>';
      header("refresh:2,url=control.php?sayfa=filoayarekle");  

      else://boş değilse

      if ( $_FILES["dosya"]["size"]> (1024*1024*5)) :

        echo '<div class="alert alert-danger mt-1">Dosya boyutu çok fazla</div>';
        header("refresh:2,url=control.php?sayfa=filoayarekle");

        else://boyutta bir problem yok ise

        $izinverilen=array("image/png","image/jpeg");

        if (!in_array ($_FILES["dosya"]["type"],$izinverilen)) :

          echo '<div class="alert alert-danger mt-1">İzin verilen uzantı değil.</div>';
          header("refresh:2,url=control.php?sayfa=filoayarekle");

          else://artık herşey tamam

          $dosyaminyolu='../img/filo/'.$_FILES["dosya"]["name"];

          move_uploaded_file($_FILES["dosya"]["tmp_name"], $dosyaminyolu);

          echo '<div class="alert alert-success mt-1">DOSYA BAŞARIYLA YÜKLENDİ.</div>';
          header("refresh:2,url=control.php?sayfa=filoayar");
          //dosya yüklendikten sonra veritabanınada bu kaydı eklemem lazım

          $dosyaminyolu2=str_replace('../','',$dosyaminyolu);

          self::sorgum($vt,"insert into filomuz (resimyol) VALUES('$dosyaminyolu2')",0);      


        endif;

      endif;

    endif;

  else:
    ?>

    <div class="col-lg-4 mx-auto mt-2">
      <div class="card card-bordered">
        <div class="card-body">
          <h5 class="title border-bottom">RESİM YÜKLEME FORMU</h5>
          <form action="" method="post" enctype="multipart/form-data">
            <p class="card-text"><input type="file" name="dosya" /></p>
            <input type="submit" name="buton" value="YÜKLE" class="btn btn-primary mb-1" />
          </form>

          <p class="card-text text-left text-danger border-top">
          * izin verilen formatlar : jgp-png <br/>
          * izin verilen max.boyut : 5 MB
        </p>

      </div>
    </div>
  </div>

    <?php

  endif;

  echo '</div></div></div>';

}
//intro resim silme
function filoayarsil($vt) {

  $introid=$_GET["id"];

  $verial=self::sorgum($vt,"select * from filomuz where id=$introid",1);

  echo '<div class="row text-center">
  <div class="col-lg-12">
  ';

  //veritabanı ver silme
  self::sorgum($vt,"delete from filomuz where id=$introid",0);
  //dosyayı silme işlemi
  unlink("../".$verial["resimyol"]);
echo '<div class="alert alert-success mt-1">DOSYA BAŞARIYLA SİLİNDİ.</div>';
  echo '</div></div>';

  header("refresh:2,url=control.php?sayfa=filoayar");
}



function filoayarguncelleme($vt){

  $gelintroid=$_GET["id"];

  echo '<div class="row text-center">
  <div class="col-lg-12">
  ';

  if ($_POST) :

    $formdangelenid=$_POST["introid"];

    if ( $_FILES["dosya"]["name"]=="") :

      echo '<div class="alert alert-danger mt-1">Dosya Yüklenmedi. Boş Olamaz</div>';
      header("refresh:2,url=control.php?sayfa=filoayar");  

      else://boş değilse

      if ( $_FILES["dosya"]["size"]> (1024*1024*5)) :

        echo '<div class="alert alert-danger mt-1">Dosya boyutu çok fazla</div>';
        header("refresh:2,url=control.php?sayfa=filoayar");

        else://boyutta bir problem yok ise

        $izinverilen=array("image/png","image/jpeg");

        if (!in_array ($_FILES["dosya"]["type"],$izinverilen)) :

          echo '<div class="alert alert-danger mt-1">İzin verilen uzantı değil.</div>';
          header("refresh:2,url=control.php?sayfa=filoayar");

          else://artık herşey tamam


          //db den mevcut veriyi çektik ve dosyayı sildik.
          $resimyolunabak=self::sorgum($vt,"select * from filomuz where id=$gelintroid",1);
          $dbgelenyol='../'.$resimyolunabak["resimyol"];
          unlink($dbgelenyol);
          //db den mevcut veriyi çektik ve dosyayı sildik.


          $dosyaminyolu='../img/filo/'.$_FILES["dosya"]["name"];
          move_uploaded_file($_FILES["dosya"]["tmp_name"], $dosyaminyolu);


          $dosyaminyolu2=str_replace('../','',$dosyaminyolu);
          self::sorgum($vt,"update filomuz set resimyol='$dosyaminyolu2' where id=$gelintroid",0);


          echo '<div class="alert alert-success mt-1">DOSYA BAŞARIYLA GÜNCELLENDİ.</div>';
          header("refresh:2,url=control.php?sayfa=filoayar");

                


        endif;

      endif;

    endif;

  else:
    ?>

    <div class="col-lg-4 mx-auto mt-2">
      <div class="card card-bordered">
        <div class="card-body">
          <h5 class="title border-bottom">RESİM GÜNCELLEME FORMU</h5>
          <form action="" method="post" enctype="multipart/form-data">
            <p class="card-text"><input type="file" name="dosya" /></p>
            <p class="card-text"><input type="hidden" name="introid" value="<?php echo $gelintroid; ?>" /></p>
            <input type="submit" name="buton" value="YÜKLE" class="btn btn-primary mb-1" /> 
          </form>

          <p class="card-text text-left text-danger border-top">
          * izin verilen formatlar : jgp-png <br/>
          * izin verilen max.boyut : 5 MB
        </p>

      </div>
    </div>
  </div>

    <?php

  endif;

  echo '</div></div></div>';

}



function hakkimizda($vt){

  echo '<div class="row text-center">
  <div class="col-lg-12 border-bottom"><h3 class="mt-3 text-info">HAKKIMIZDA AYARLARI</h3></div>';

  if (!$_POST) :



  
  $sonbilgi=self::sorgum($vt,"select * from hakkimizda",1);


    echo '<div class="col-lg-6 mx-auto">

    <div class="row border border-light p-1 m-1">


    <div class="col-lg-3 border-bottom bg-light" id="hakkimizdayazilar">
    Resim
    </div>

    <div class="col-lg-9 border-bottom">
    <img src="../'.$sonbilgi["resim"].'"><br>
    <form action="" method="post" enctype="multipart/form-data">
    <input type="file" name="dosya">
    </div>

    <div class="col-lg-3 border-bottom bg-light pt-3" id="hakkimizdayazilarn">
    Başlık
    </div>

    <div class="col-lg-9 border-bottom">
    <input type="text" name="baslik" class="form-control m-2" value="'.$sonbilgi["baslik"].'">
    </div>

    <div class="col-lg-3 bg-light" id="hakkimizdayazilar">
    İçerik
    </div>

    <div class="col-lg-9">
    <textarea name="icerik" class="form-control" rows="8">'.$sonbilgi["icerik"].'</textarea>
    </div>

    <div class="col-lg-12 border-top">
    <input type="submit" name="guncel" value="GÜNCELLE" class="btn btn-primary m-2">
    </form>
    </div>
    </div>';

else:

$baslik=$_POST["baslik"];
$icerik=$_POST["icerik"];
  //form Başladıysa


if (@$_FILES["dosya"]["name"]!="") :



      if ( $_FILES["dosya"]["size"]< (1024*1024*5)) :



        $izinverilen=array("image/png","image/jpeg");

        if (in_array ($_FILES["dosya"]["type"],$izinverilen)) :


          $dosyaminyolu='../img/'.$_FILES["dosya"]["name"];

          move_uploaded_file($_FILES["dosya"]["tmp_name"], $dosyaminyolu);


          $veritabaniicin=str_replace('../','',$dosyaminyolu);


      endif;
   endif;
endif;

if ( @$_FILES["dosya"]["name"]!="") :
  self::sorgum($vt,"update hakkimizda set baslik='$baslik',icerik='$icerik',resim='$veritabaniicin'",0);

  echo '
  <div class="col-lg-6 mx-auto">
  <div class="alert alert-success mt-1">GÜNCELLEME BAŞARILI.
  </div>
  ';
  echo '</div></div>';

  header("refresh:2,url=control.php?sayfa=hakkimizayar");

else:

  echo '<div class="alert alert-success mt-1">GÜNCELLEME BAŞARILI.</div>';
  echo '</div></div>';

  header("refresh:2,url=control.php?sayfa=hakkimizayar");

  self::sorgum($vt,"update hakkimizda set baslik='$baslik',icerik='$icerik'",0);

  echo '
  <div class="col-lg-6 mx-auto">
  <div class="alert alert-success mt-1">GÜNCELLEME BAŞARILI.
  </div>
  ';

endif;



echo '</div>';

endif;//en ana if

}


function hizmetlerhepsi($vt){
        echo '<div class="row text-center">
        <div class="col-lg-12">
        <h4 class="float-left mt-3 text-info mb-2">
        <a href="control.php?sayfa=hizmetekle" class="ti-plus bg-success p-1 text-white mr-2 mt-3"></a>
        Hizmetler Ayarları</h4> </div>';
    
    $introbilgiler=self::sorgum($vt,"select * from hizmetler",2);
    while($sonbilgi=$introbilgiler->fetch(PDO::FETCH_ASSOC)):
        echo '<div class="col-lg-6">
        <div class="row card-bordered p-1 m-1 bg-light">
        <div class="col-lg-10 pt-1 pb-1">
        <h5>'.$sonbilgi["baslik"].'</h5>
        </div>
        <div class="col-lg-2 text-right">
        <a href="control.php?sayfa=hizmetguncelle&id='.$sonbilgi["id"].'" class="ti-reload  text-success" style="font-size:20px;"></a>
        <a href="control.php?sayfa=hizmetsil&id='.$sonbilgi["id"].'" class="ti-trash  text-danger pl-1" style="font-size:20px;"></a>
        </div>
        <div class="col-lg-12 border-top text-secondary">
        '.$sonbilgi["icerik"].'
        </div>

        </div>
        </div>';
    endwhile;
    echo '</div>';
    }

    function hizmetekleme($vt){
        echo '<div class="row text-center">
        <div class="col-lg-12 border-bottom">
        <h3 class=" mt-3 text-info">Hizmet Ekle<h3>
        </div>';
   
        if(!$_POST):
        
        echo '<div class="col-lg-6 mx-auto">
        <div class="row card-bordered p-1 m-1 bg-light">
        <div class="col-lg-2 pt-3">
        Başlık
        </div>
        <div class="col-lg-10 p-2">
        <form action="" method="post">
        <input type="text" name="baslik" class="form-control" />
        
        </div>

        <div class="col-lg-12 border-top p-2 ">
        İçerik
        </div>
        <div class="col-lg-12 border-top p-2">
        <textarea name="icerik" rows="5" class="form-control"></textarea>
        </div>
        <div class="col-lg-12 border-top p-2">
        <input type="submit" name="buton" value="Hizmet Ekle" class="btn btn-primary"/>
        </form>
        </div>

        </div>
        </div>';
        else:
            $baslik=htmlspecialchars($_POST["baslik"]);
            $icerik=htmlspecialchars($_POST["icerik"]);
            if($baslik=="" && $icerik==""):
                echo '<div class="col-lg-6 mx-auto">
                <div class="alert alert-danger mt-5">
                Veriler boş olamaz.</div></div>';
                header("refresh:2,url=control.php?sayfa=hizmetler");
            else:
                self::sorgum($vt,"insert into hizmetler (baslik,icerik) values('$baslik','$icerik')",0);
                echo '<div class="col-lg-6 mx-auto">
                <div class="alert alert-success mt-5">
                Ekleme başarılı.</div></div>';
                header("refresh:2,url=control.php?sayfa=hizmetler");
            endif;
    endif;
    echo '</div>';
    }


    function hizmetguncelleme($vt){
        echo '<div class="row text-center">
        <div class="col-lg-12 border-bottom">
        <h3 class=" mt-3 text-info">Hizmet Guncelleme<h3>
        </div>';
        
        $kayitid=$_GET["id"];
        $kayitbilgial=self::sorgum($vt,"select * from hizmetler where id=$kayitid",1);
        if(!$_POST):
        
        echo '<div class="col-lg-6 mx-auto">
        <div class="row card-bordered p-1 m-1 bg-light">
        <div class="col-lg-2 pt-3">
        Başlık
        </div>
        <div class="col-lg-10 p-2">
        <form action="" method="post">
        <input type="text" name="baslik" class="form-control" value="'.$kayitbilgial["baslik"].'"/>
        
        </div>

        <div class="col-lg-12 border-top p-2 ">
        İçerik
        </div>
        <div class="col-lg-12 border-top p-2">
        <textarea name="icerik" rows="5" class="form-control">'.$kayitbilgial["icerik"].'</textarea>
        </div>
        <div class="col-lg-12 border-top p-2">
        <input type="hidden" name="kayitidsi" value="'.$kayitid.'" />
        <input type="submit" name="buton" value="Hizmet Güncelle" class="btn btn-primary"/>
        </form>
        </div>

        </div>
        </div>';
        else:
            $baslik=htmlspecialchars($_POST["baslik"]);
            $icerik=htmlspecialchars($_POST["icerik"]);
            $kayitidsi=htmlspecialchars($_POST["kayitidsi"]);
            if($baslik=="" && $icerik==""):
                echo '<div class="col-lg-6 mx-auto">
                <div class="alert alert-danger mt-5">
                Veriler boş olamaz.</div></div>';
                header("refresh:2,url=control.php?sayfa=hizmetler");
            else:
                self::sorgum($vt,"update hizmetler set baslik='$baslik',icerik='$icerik' where id=$kayitidsi",0);
                echo '<div class="col-lg-6 mx-auto">
                <div class="alert alert-success mt-5">
                Güncelleme başarılı.</div></div>';
                header("refresh:2,url=control.php?sayfa=hizmetler");
            endif;
    endif;
    echo '</div>';
}

function hizmetsil($vt){

 $kayitid=$_GET["id"];

 

  echo '<div class="row text-center">
  <div class="col-lg-12">
  ';

  
  self::sorgum($vt,"delete from hizmetler where id=$kayitid",0);
  
 
echo '<div class="alert alert-success mt-1">DOSYA BAŞARIYLA SİLİNDİ.</div>';
  echo '</div></div>';

  header("refresh:2,url=control.php?sayfa=hizmetler");
}

    
} // yonetim class sonu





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
           $iletisimbaslik;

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

        $sonucum = $introal->fetch(); 
            echo '<div class="section-header">
        <h2>HİZMETLERİMİZ</h2>
        <p>'.$sonucum["hizmetlerbaslik"].'</p>
   		 </div>
    
    <div class="row">
    
    		<div class="col-lg-6">
            	<div class="box wow fadeInLeft">
                	<div class="icon"><i class="fa fa-bar-chart"></i></div>
                    <h4 class="title"><a href="#">'.$sonucum["baslik1"].'</a></h4>
                    <p class="description">'.$sonucum["icerik1"].'</p>
                    </div> 
                  </div>
                  
                  	<div class="col-lg-6">
            	<div class="box wow fadeInRight">
                	<div class="icon"><i class="fa fa-picture-o"></i></div>
                    <h4 class="title"><a href="#">'.$sonucum["baslik2"].'</a></h4>
                    <p class="description">'.$sonucum["icerik2"].'</p>
                    </div> 
                  </div>
                  
                  	<div class="col-lg-6">
            	<div class="box wow fadeInLeft" >
                	<div class="icon"><i class="fa fa-map"></i></div>
                    <h4 class="title"><a href="#">'.$sonucum["baslik3"].'</a></h4>
                    <p class="description">'.$sonucum["icerik3"].'</p>
                    </div> 
                  </div>
                  
                  	<div class="col-lg-6">
            	<div class="box wow fadeInRight">
                	<div class="icon"><i class="fa fa-shopping-bag"></i></div>
                    <h4 class="title"><a href="#">'.$sonucum["baslik4"].'</a></h4>
                    <p class="description">'.$sonucum["icerik4"].'</p>
                    </div> 
                  </div>
                   </div> ' ;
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