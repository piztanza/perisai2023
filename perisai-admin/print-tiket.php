<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>print ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/print.css">
  </head>
  <body>

<?php
session_start();
  include('server/connection.php');
  include('logics/functions.php');

  if(isset($_POST['button-print'])) {

    // handle if there is no print_data
    if(!isset($_POST['print_data'])) {
      // echo "
      //   <script>
      //     alert('Tidak ada user yang dipilih');
      //     window.location.href = 'manage-data.php';
      //   </script>
      // ";

      // $datas = $_POST['print_data'];
      $userId = $_SESSION['user_id'];

      $query = mysqli_query($conn, "SELECT * FROM users  WHERE scanner_by='$userId' ORDER BY scanned_time DESC LIMIT 1");
      $d = mysqli_fetch_assoc($query);
      
      $nama = $d['fullname'];
      $instansi = $d['instansi'];
      $email = $d['email'];
      $username = explode("@", $email);
      $username = strtolower(reset($username));

      $phone = $d['phone'];

  ?>

    <main class="print-wrapper">
      <section class="main-section">
        <div class="barcode-wrapper">
          <div class="barcode">
            <!-- <div style="width: 100%; height: 100%; aspect-ratio: 1; background: black;"></div> -->
            <img src="https://perisai2023.id/qr_codes/idcard/<?= $username ?>_qrcode.png" alt="qr code" class="img-contain">
          </div>
        </div>
        <div class="identity-wrapper">
          <div class="identity">
            <h3 class="my-name">
              <?= $nama ?>
            </h3>
            <p class="instansi">
              <?= $instansi ?>
            </p>
            <p class="instansi">
              <?= $email ?>
            </p>
            <p class="instansi">
              <?= $phone ?>
            </p>
          </div>
        </div>
      </section>
    </main>

<?php

    } else {
      $datas = $_POST['print_data'];
  
      foreach($datas as $key => $data) {
  
        $query = mysqli_query($conn, "SELECT * FROM users WHERE id ='$data'");
        $d = mysqli_fetch_assoc($query);
        
        $nama = $d['fullname'];
        $instansi = $d['instansi'];
        $email = $d['email'];
        $username = explode("@", $email);
        $username = strtolower(reset($username));
  
        $phone = $d['phone'];
    }

?>


    <main class="print-wrapper">
      <section class="main-section">
        <div class="barcode-wrapper">
          <div class="barcode">
            <!-- <div style="width: 100%; height: 100%; aspect-ratio: 1; background: black;"></div> -->
            <img src="https://perisai2023.id/qr_codes/idcard/<?= $username ?>_qrcode.png" alt="qr code" class="img-contain">
          </div>
        </div>
        <div class="identity-wrapper">
          <div class="identity">
            <h3 class="my-name">
              <?= $nama ?>
            </h3>
            <p class="instansi">
              <?= $instansi ?>
            </p>
            <p class="instansi">
              <?= $email ?>
            </p>
            <p class="instansi">
              <?= $phone ?>
            </p>
          </div>
        </div>
      </section>
    </main>
    <?php } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <!-- <script src="assets/js/script.js"></script> -->
    <script>
      window.print();
    </script>
  </body>
</html>

<?php
}
?>