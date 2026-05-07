<?php
session_start();

// if(!isset($_SESSION['user_id'])) {
//   header('Location: login.php');
//   exit;
// }

if (isset($_GET['mail'])) {
  // header("Location: index.php"); // Redirect to the login page if not logged in
  // exit();
  $email = $_GET['mail'];
  include("server/connection.php");
  $sql = "select * from users where email='$email'";
  $query = mysqli_query($conn, $sql);
  $result = mysqli_fetch_array($query);
  $fullname = $result['fullname'];
  $currentDateTime = date("Y-m-d H:i:s");
  $adminId = $_SESSION['user_id'];
  $sqlUpdate = "update users set status='scanned', status_id=1, scanned_time='$currentDateTime', scanner_by='$adminId' where email='$email'";
  $queryUpdate = mysqli_query($conn, $sqlUpdate);
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verification Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://perisai2023.id/assets/css/style.css">
    <style>
      @font-face {
        font-family: "library 3am";
        src: url("assets/fonts/library-3am/library-3-am.3am.otf");
      }
      .font-special {
        font-family: "library 3am";
      }
      .wrapping {
        padding: 1.5em 1em;
      }
      @media (min-width: 720px) {
        .wrapping {
          padding: 5em 2.5em;
        }
      }
    </style>
  </head>
  <body style="background-image: linear-gradient(143deg, #005256 5%, #002d2e 50%, #000f10 99.9999%);">

    <main class="py-3 position-relative" style="min-height: 100vh;">
      <section class="section-base position-relative bg-transparent d-flex justify-content-between align-items-stretch w-100 px-3 pt-2 mb-5">
        <div class="my-icons" style="width: calc(45px + (2 * .5em)); aspect-ratio: 1;">
          <div class="text-decoration-none d-block">
            <img src="img/gambar/logo-kementrian-white.png" alt="gambar" class="w-100 h-100 p-0">
          </div>
        </div>
        <div class="my-icons px-2" style="width: calc(45px + (2 * .5em)); aspect-ratio: 1;">
          <div class="text-decoration-none d-block">
            <img src="img/gambar/logo-sawit-white.png" alt="gambar" class="w-100 h-100 p-0">
          </div>
        </div>
      </section>

      <section class="py-4"></section>

      <section class="section-base mx-2 mb-5">
        <div class="px-2 py-2 mx-2 input-wrapper d-block" style="background: #ffffff;">
          <div class="input-wrapper flex-column align-items-center justify-content-center wrapping" style="border: 2px solid #005256; background-image: none;">
            <?php if (isset($_GET['mail'])) { ?>
            <div class="w-100 mb-4" >
              <p class="mb-5 text-center" style="color: #005256; font-size: clamp(1.5em,3vw,3em);">Selamat Datang!</p>
              
              <p class="mb-5 text-center fw-semibold" style="color: #005256; line-height: normal; font-size: clamp(1em,3vw,2em);">
                <?=$fullname?>
              </p>
              <p class="text-xs text-center mb-1" style="color: #005256;">
                verifikasi kode-QR anda telah berhasil.
              </p>
            </div>

            <div class="w-100 mb-3">
              <div class="garis" style="border-color: #005256; width: 80%;"></div>
            </div>

            <div class="w-100 mb-4">
              <p class="text-center mb-1" style="color: #005256; font-size: clamp(12px, 3vw, 1.3em);">
                Selamat Datang Di Acara
              </p>
            </div>
            <?php } ?>

            <div id="qrinput"></div>
          </div>
        </div>
      </section>

      <section>
        <div class="section-base">
          <div class="w-100" style="aspect-ratio: 1;">
            <img src="img/gambar/icon-neon.svg" alt="gambar" class="w-100 h-100">
          </div>
        </div>
        <!-- <div class="d-flex justify-content-center align-items-center mb-2">
          <h3 class="text-special text-white text-center" style="font-size: clamp(1.2em,3vw,4em);">
            PEKAN RISET SAWIT
            <br>
            INDONESIA TAHUN 2023
          </h3>
        </div> -->
      </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="assets/js/script.js"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        let barcode = '';
        let timeoutId;
        const urlParams = new URLSearchParams(window.location.search);
        const codeUrl = urlParams.get("code");
        const mailUrl = urlParams.get("mail");

        if (mailUrl) {
          if (sessionStorage.getItem("code") != codeUrl) {
            alert('Anda tidak dapat melakukan scan sebelum acara !');
            window.location.href = 'https://google.com';
          }
        }

        document.addEventListener('keydown', function(evt) {
          if (timeoutId) {
            clearTimeout(timeoutId);
          }

          if (evt.key === 'Enter') {
            if (barcode) {
              handleBarcode(barcode);
              barcode = '';
            }
          } else if (evt.key !== 'Shift') {
            barcode += evt.key;
          }

          timeoutId = setTimeout(() => {
            barcode = '';
          }, 200); // Change the interval as needed
        });

        function handleBarcode(scanned_barcode) {
          document.querySelector('#qrinput').innerHTML = scanned_barcode;
          let code = Math.floor(Math.random() * 1000000);
          sessionStorage.setItem('code', code);

          window.location.href = scanned_barcode + `&code=${code}`;
        }
      });

    </script>
  </body>
</html>