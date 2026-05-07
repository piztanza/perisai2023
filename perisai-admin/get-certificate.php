<?php
  include("server/connection.php");
  set_time_limit(60);
  
  $query = mysqli_query($conn, "SELECT * FROM users");
  
  // header('content-type:image/jpeg');
  // $font = "assets/fonts/montserrat/Montserrat-Bold.ttf";
  // $sertifikat = imagecreatefromjpeg("img/sertifikat.jpg");
  // $color = imagecolorallocate($sertifikat, 11, 90, 39);
  // $nama = strtoupper("Muhammad Ahyar M.pd");

  // $pecah = explode(" ", $nama);
  // $len = count($pecah);

  // $font_size = 28;
  // $text = imagettfbbox($font_size, 0, $font, $nama);
  // $text_width = $text[2] - $text[0]; // Lebar teks

  // // Lebar gambar
  // $image_width = imagesx($sertifikat) - 440;

  // // Hitung posisi x agar teks berada di tengah gambar
  // $x = ($image_width - $text_width) / 2;

  // imagettftext($sertifikat, $font_size, 0, (430 + $x), 530, $color, $font, $nama);
  // imagejpeg($sertifikat);
  // imagedestroy($sertifikat);

  while($assoc = mysqli_fetch_assoc($query)) {
    $nama = strtoupper($assoc['fullname']);
    $email = $assoc['email'];
    $id = $assoc['id'];

    $username = explode("@", $email);
    $username = $username[0];

    header('content-type:image/jpeg');
    $font = "assets/fonts/montserrat/Montserrat-Bold.ttf";
    $sertifikat = imagecreatefromjpeg("img/sertifikat.jpg");
    $color = imagecolorallocate($sertifikat, 11, 90, 39);

    $pecah = explode(" ", $nama);
    $len = count($pecah);

    $font_size = 28;
    $text = imagettfbbox($font_size, 0, $font, $nama);
    $text_width = $text[2] - $text[0]; // Lebar teks

    // Lebar gambar
    $image_width = imagesx($sertifikat) - 440;

    // Hitung posisi x agar teks berada di tengah gambar
    $x = ($image_width - $text_width) / 2;

    imagettftext($sertifikat, $font_size, 0, (430 + $x), 530, $color, $font, $nama);
    imagejpeg($sertifikat, "certificate/".$username."_".$id.".jpg");
    imagedestroy($sertifikat);
  }

?>