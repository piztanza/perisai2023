<?php
  session_start();

  // Check if the user is logged in
  if (!isset($_SESSION['user_id'])) {
      header("Location: login.php"); // Redirect to the login page if not logged in
      exit();
  }
  $id = $_SESSION['user_id'];
  $fullname = $_SESSION['fullname'];
  $email = $_SESSION['email'];
  $username = explode("@", $email);
  $username = $username[0];
  $qr_path = $username . '_qrcode.png';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
      .selamat-datang {
        padding: 0 2em;
      }
      @media (min-width: 720px) {
        .selamat-datang {
          padding: 0 17em;
        }
      }
      .myScrollbar2::-webkit-scrollbar {
        display: none;
      }
    </style>
  </head>
  <body>

    <main class="py-3" style="min-height: 100vh;">
      <nav class="my-nav bg-white overflow-hidden" id="my-nav" data-sidebar="sidebar" style="min-height: 100vh; z-index: 90;">
        <div class="myScrollbar2 w-100 h-100" style="overflow-y: auto;">
          <div class="d-flex flex-column align-items-center pt-3 px-2" style="gap: .5em;">
            <button class="bg-transparent input-transparent input-wrapper justify-content-center w-100 h-100 ml-2 mt-2" style="background-image: none; border-radius: 0;" data-sidebar="button-close" id="toggleButton">
              <div class="my-icons px-2">
                <img src="img/burger-menu.svg" alt="icon-menu" class="w-100 h-100">
              </div>
            </button>
            
            <div class="garis mb-1" style="border-color: #005256; width: 80%;"></div>
            
            <div class="mb-3">
              <a href="home.php" class="d-flex flex-column align-items-center text-decoration-none cursor-pointer w-100 h-100 px-2">
                <div class="my-icons px-2">
                  <img src="img/gambar/barcode.svg" alt="home" class="w-100 h-100">
                </div>
                <p class="text-xs mb-0" style="color: #005256; line-height: 1; width: min-content">Barcode</p>
              </a>
            </div>
            <div class="mb-3">
              <a href="profile.php" class="d-flex flex-column align-items-center text-decoration-none cursor-pointer w-100 h-100 px-2">
                <div class="my-icons px-2">
                  <img src="img/user.svg" alt="profile" class="w-100 h-100">
                </div>
                <p class="text-xs mb-0" style="color: #005256; line-height: 1; width: min-content">Profile</p>
              </a>
            </div>
            <div class="mb-3">
              <a href="rundown.php" class="d-flex flex-column align-items-center text-decoration-none cursor-pointer w-100 h-100 px-2">
                <div class="my-icons px-2">
                  <img src="img/rundown.svg" alt="rundown" class="w-100 h-100">
                </div>
                <p class="text-xs mb-0" style="color: #005256; line-height: 1; width: min-content">About events</p>
              </a>
            </div>
            <div class="mb-3">
              <a href="e-vote.php" class="d-flex flex-column align-items-center text-decoration-none cursor-pointer w-100 h-100 px-2">
                <div class="my-icons px-2">
                  <img src="img/gambar/evote-icon.svg" alt="location" class="w-100 h-100">
                </div>
                <p class="text-xs mb-0" style="color: #005256; line-height: 1;">E-Vote</p>
              </a>
            </div>
            <div class="mb-3">
              <a href="index.php" class="d-flex flex-column align-items-center text-decoration-none cursor-pointer w-100 h-100 px-2">
                <div class="my-icons px-2">
                  <img src="img/home.svg" alt="home" class="w-100 h-100">
                </div>
                <p class="text-xs mb-0" style="color: #005256; line-height: 1; width: min-content">Home</p>
              </a>
            </div>
            <div class="mb-3">
              <a href="logout.php" class="d-flex flex-column align-items-center text-decoration-none cursor-pointer w-100 h-100 px-2">
                <div class="my-icons px-2">
                  <img src="img/gambar/logout.svg" alt="location" class="w-100 h-100" style="filter:  invert(25%) sepia(12%) saturate(4880%) hue-rotate(143deg) brightness(94%) contrast(102%);">
                </div>
                <p class="text-xs mb-0" style="color: #005256; line-height: 1; width: min-content">Logout</p>
              </a>
            </div>
          </div>
        </div>
      </nav>
      
      <section class="mb-3">
        <div class="d-flex ps-2" style="gap: 2em;">
          <button class="bg-transparent input-transparent input-wrapper my-icons ml-2 mt-2" style="background-image: none; border-radius: 0;" data-sidebar="button-sidebar">
            <img src="img/burger-menu.svg" alt="icon-menu" class="w-100 h-100" style="filter: brightness(0) invert(1)" id="toggleButton2">
          </button>
        </div>
      </section>

      <?php
        // handle verifikasi email
        if(!isset($_SESSION['status_verifikasi']) || empty($_SESSION['status_verifikasi']) || $_SESSION['status_verifikasi'] === 0) :
      ?>
        <section class="mb-3">
          <div class="alert alert-danger alert-dismissible fade show w-100 mb-0" role="alert">
            <p class="text-start mb-0" style="color: #005256; line-height: normal; font-size: clamp(1em, 3vw, 1.5em);">
              Silahkan 
              <a href="get-code.php?getcode=<?= $id ?>" class="bg-transparent text-primary text-decoration-none fw-semibold" style="border: none; outline: none;">
                <i>klik disini</i>
              </a> 
              untuk mendapatkan kode verifikasi email melalui email anda
            </p>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        </section>
      <?php endif; ?>

      <section class="selamat-datang mb-5">
        <div class="px-2 text-start">
          <h3 class=" fw-semibold text-white mb-0" style="font-style: italic; font-size: clamp(24px,3vw,40px);">Halo,</h3>
          <p class="fw-normal text-white" style="font-size: clamp(24px,3vw,40px);">
            Selamat Datang!
          </p>
        </div>
      </section>

      <section class="section-base mb-2">
        <div class="px-2">
          <h3 class="fw-semibold text-white mb-1 text-center" style="font-style: italic; font-size: clamp(24px,3vw,40px);"><?=$_SESSION['fullname']?></h3>
          <div class="garis mb-5"></div>
        </div>
      </section>

      <section class="section-base d-flex justify-content-center align-items-center mb-5">
        <div class="banner">
          <img src="qr_codes/<?=$qr_path?>" alt="banner" class="w-100 h-100">
          
        </div>
      </section>

      <section class="section-base">
        <p class="text-xs text-white" style="line-height: normal;">
          *Gunakan QR-Code ini pada
          saat proses verifikasi.
        </p>
      </section>

      <section class="section-base mb-2">
        <div class="px-2">
          <h3 class="fw-semibold text-white mb-1 text-center" style="font-style: italic;"><?=$_SESSION['instansi']?></h3>
          <!-- <div class="garis mb-3"></div> -->
        </div>
      </section>
    </main>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="assets/js/script.js"></script>
  </body>
</html>