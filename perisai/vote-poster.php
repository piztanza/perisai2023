<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>vote poster</title>
</head>
<body>
  
  <form action="" method="post" enctype="multipart/form-data">
    <input type="text" name="nama" placeholder="nama pemilik">
    <input type="text" name="title" placeholder="judul">
    <input type="file" name="imgposter">
    <textarea name="desc" id="" cols="30" rows="10" placeholder="deskripsi"></textarea>
    
    <button type="submit" name="submit">submit</button>
  </form>
</body>
</html>

<?php
  // id, nama, deskripsi, imgposter, imgqrcode, jumlah vote

  if(isset($_POST['submit'])) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    include 'server/koneksi.php';
    include str_replace("\\", "/",dirname(__FILE__)) . "/phpqrcode/qrlib.php";

    $nama = $_POST['nama'];
    $title = $_POST['title'];
    $desc = $_POST['desc'];
    $imgPoster = $_FILES['imgposter']['name'];
    $imgPostertmp = $_FILES['imgposter']['tmp_name'];

    $query = mysqli_query($conn, "INSERT INTO posters (nama, title, `desc`, imgposter, total_vote) VALUES ('$nama', '$title', '$desc','$imgPoster', 0)");

    if($query) {
      $id = mysqli_insert_id($conn);

      move_uploaded_file($imgPostertmp, "img/poster-vote/$imgPoster");
    
      // isi qrcode yang ingin dibuat. akan muncul saat di scan
      $isi = "https://perisai2023.id/login-poster.php?idposter=$id";

      // QR code configuration (size, error correction, etc.)
      $eccLevel = 'L'; // Error correction level (L, M, Q, H)
      $pixelSize = 10; // Pixel size
      $margin = 4; // Margin around the QR code

      $username = explode(" ", $nama);
      $username = $username[0] . $id . '_qrcode.png';

      // Path to save the QR code image
      // $filePath = "qr_codes/" . $email . "_qrcode.png"; // Relative path to your server's root directory
      $filePath = str_replace("\\", "/",dirname(__FILE__)) . '/qr_codes/poster/' . $username;

      // Generate the QR code
      QRcode::png($isi, $filePath);

      $update = mysqli_query($conn, "UPDATE posters SET imgqrcode = '$username' WHERE id_poster = '$id'");

      if($update) {
        echo "
        <script>alert('berhasil')</script>
        ";
        exit;
      }
    }

    
  }
?>