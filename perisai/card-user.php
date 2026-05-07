<?php
// Check if the user is logged in
if (!isset($_GET['user_id'])) {
    header("Location: login.php"); // Redirect to the login page if not logged in
    exit();
} else {
  include('server/koneksi.php');
  
  $id = mysqli_escape_string($conn, $_GET['user_id']);
  
  $query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$id'");
  $user = mysqli_fetch_assoc($query);

  $fullname = $user['fullname'];
  $instansi = $user['instansi'];
  $email = $user['email'];
  $phone = $user['phone'];
  $username = explode("@", $email);
  $username = $username[0];
  $qr_path = 'idcard/' . $username . '_qrcode.png';
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Card User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
      .logos {
        padding: 0 .35em;
      }
      .p-card {
        padding: 1.5em 0;
      }
      @media (min-width: 720px) {
        .logos {
          padding: 0 1em;
        }
        .p-card {
          padding: 3em 0;
        }
      }
    </style>
  </head>
  <body style="background: #e6e6e6;">

    <main class="py-3" style="min-height: 100vh;">

      <!-- <div class="section-base d-flex justify-content-center align-items-center mb-5">
        <h3 class="text-special text-white" style="font-size: clamp(1em,3vw,4em);">Hallo</h3>
      </div> -->

      <section class="section-base mb-5">
        
        <div class="w-100 bg-white" data-print="card-wrapper">
          <div class="w-100 p-3 d-flex justify-content-between" style="background: #005256;">
            <div style="width: clamp(1.5em,10%,6em); aspect-ratio: 1;">
              <img src="img/gambar/logo-kementrian-white.png" alt="banner" class="w-100 h-100">
            </div>
            <div class="d-flex justify-content-center align-items-center">
              <h3 class="text-special text-white" style="font-size: clamp(.5em,3vw,2.5em);">PEKAN RISET SAWIT INDONESIA</h3>
            </div>
            <div class="logos" style="width: clamp(1.5em,10%,6em); aspect-ratio: 1;">
              <img src="img/gambar/logo-sawit-white.png" alt="banner" class="w-100 h-100">
            </div>
          </div>
          <div class="w-100 px-3 p-card d-flex">
            <div class="col-lg-4 col-md-4 col-sm-4 col-4">
              <div style="width: clamp(100%, 100%, 75%);">
                <img src="qr_codes/<?=$qr_path?>" alt="banner" class="w-100 h-100">
              </div>
            </div>
            <div class="col-lg-8 col-md-8 col-sm-8 col-8 pt-2 d-flex flex-column justify-content-center overflow-hidden">
              <p class="fw-semibold text-start mb-2" style="font-size: clamp(12px,2vw,1.7em);">
                <?= $fullname ?>
              </p>
              <p class="fw-semibold text-start mb-2" style="font-size: clamp(12px,2vw,1.7em);">
                <?= $instansi ?>
              </p>
              <p class="fw-semibold text-start mb-2" style="font-size: clamp(12px,2vw,1.7em);">
                <?= $email ?>
              </p>
              <p class="fw-semibold text-start mb-2" style="font-size: clamp(12px,2vw,1.7em);">
                <?= $phone ?>
              </p>
            </div>
          </div>
        </div>

        <div class="d-flex align-items-center justify-content-center mt-4">
          <div class="col-lg-4 col-md-4 col-sm-12 col-12">
            <button type="button" data-print="btn-print" class="bg-white text-xs input-wrapper justify-content-center input-transparent text-decoration-none fw-bold mx-auto py-3 px-4" style="color: #005256; box-shadow: 3px 7px 9px 0px #000000; width: min(80%, 75%); <?php !isset($_SESSION['status_verifikasi']) || empty($_SESSION['status_verifikasi']) || $_SESSION['status_verifikasi'] < 1 ? 'disabled readonly' : ''; ?>">
              download
            </button>
          </div>
        </div>
        <!-- <div class="w-100 p-3 d-flex justify-content-center" style="background: #005256;">
          <div class="d-flex justify-content-center align-items-center">
            <h3 class="text-white" style="font-size: clamp(.5em,3vw,2.5em);">VISITOR</h3>
          </div>
        </div> -->
      </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.min.js"></script>
      <script>
        const card = document.querySelector('[data-print="card-wrapper"]');
        const btn = document.querySelector('[data-print="btn-print"]');

        btn.addEventListener('click', function() {
          html2canvas(card).then(function(canvas) {
            var image = canvas.toDataURL("image/png").replace("image/png", "image/octet-stream");

            // Membuat elemen anchor untuk men-download gambar
              var a = document.createElement('a');
              a.href = image;
              a.download = 'gambar.png';

              // Simulasikan klik pada elemen anchor
              a.click();
          })
        })
      </script>
  </body>
</html>