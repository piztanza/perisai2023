<?php
  session_start();

  // Check if the user is logged in
  if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to the login page if not logged in
    exit();
  }

  include('server/koneksi.php');
  $id = $_SESSION['user_id'];
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rundown</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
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

      <!-- Modal -->
      <div class="modal fade" id="staticBackdrop" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable overflow-hidden">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="staticBackdropLabel">Schedule Day 1</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="w-100 overflow-hidden">
                <img src="img/gambar/day 1.png" alt="gambar" class="w-100 h-100">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal -->
      <div class="modal fade" id="staticBackdrop2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable overflow-hidden">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="staticBackdropLabel">Schedule Day 2</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="w-100 overflow-hidden">
                <img src="img/gambar/day 2.png" alt="gambar" class="w-100 h-100">
              </div>
            </div>
          </div>
        </div>
      </div>
      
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
      
      <section class="section-base d-flex justify-content-center align-items-center mb-4">
        <h3 class="text-special text-white" style="font-size: clamp(1em,3vw,4em);">Event Location</h3>
      </section>

      <div class="row mx-0">
        <div class="col-md-6 col-sm-12 px-0">
          <div class="d-flex flex-column align-items-center mx-0">
            <div style="width: clamp(50%,75%,100%);">
              <section class="section-base d-flex justify-content-center align-items-center mb-4 p-0 pt-4">
                <div class="col-lg-8">
                  <img src="img/gambar/icon-neon.svg" alt="gambar" class="w-100 h-100">
                </div>
              </section>
            </div>
            <div style="width: clamp(50%,50%,100%);">
              <div class="d-flex align-items-center justify-content-center flex-column mx-0">
                <div class="w-100">
                  <p class="text-xs text-white">Agenda</p>
                  <div class="d-flex align-items-center justify-content-center pb-3">
                    <button type="button" data-bs-toggle="modal" data-bs-target="#staticBackdrop" class="bg-white w-100 px-3 py-2 w-50 btn-shadow" style="border-radius: 30px; border: none; outline: none; margin-bottom: 1em; box-shadow: 3px 7px 9px 0px #000000;">
                      <div class="d-block text-decoration-none text-base fw-bold" style="color: #005256; font-size: clamp(1em,5vw,2em)">
                        Day 1
                      </div>
                    </button>
                  </div>
                </div>
                <div class="w-100">
                  <div class="d-flex align-items-center justify-content-center pb-3">
                    <button type="button" data-bs-toggle="modal" data-bs-target="#staticBackdrop2" class="bg-white w-100 px-3 py-2 w-50" style="border-radius: 30px; border: none; outline: none; margin-bottom: 1em; box-shadow: 3px 7px 9px 0px #000000;">
                      <div class="d-block text-decoration-none text-base fw-bold" style="color: #005256; font-size: clamp(1em,5vw,2em)">
                        Day 2
                      </div>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <section class="img-480-only px-3 d-flex justify-content-center align-items-center mb-4">
            <p class="text-white text-center" style="font-size: 14px;">
              The Westin Surabaya
            </p>

            <div class="d-flex flex-row align-items-center" style="gap: .5em">
              <button class="bg-white input-transparent input-wrapper my-icons ml-2 mt-2" style="background-image: none; border-radius: 50%; box-shadow: 3px 7px 9px 0px #000000;" onclick="copyText()">
                <img src="img/copy.svg" alt="icon-menu" class="w-100 h-100">
              </button>

              <p id="textToCopy" class="text-white fw-medium text-start mb-0">
                The Westin Surabaya | Pakuwon Mall Jalan, Jl. Raya Lontar No.2, Puncak Indah, Surabaya, East Java 60216
              </p>
            </div>
          </section>
        </div>

        <div class="col-md-6 col-sm-12 px-0">
          <section class="px-2 mb-2">
            <div class="overflow-hidden mb-4" style="width: clamp(50%, 75%, 100%); aspect-ratio: 1; border-radius: 8px;">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.56921187701!2d112.67542139167276!3d-7.2897542747336415!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fc498f1cffc5%3A0xc0718e958df80ba0!2sThe%20Westin%20Surabaya!5e0!3m2!1sid!2sid!4v1697044436833!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="w-100 h-100"></iframe>
            </div>

            <p class="img-320-only text-white text-center" style="font-size: 14px;">
              The Westin Surabaya
            </p>

            <div class="img-320-only d-flex flex-row align-items-center" style="gap: .5em">
              <button class="bg-white input-transparent input-wrapper my-icons ml-2 mt-2" style="background-image: none; border-radius: 50%; box-shadow: 3px 7px 9px 0px #000000;" onclick="copyText()">
                <img src="img/copy.svg" alt="icon-menu" class="w-100 h-100">
              </button>

              <p class="text-white fw-medium text-start mb-0" style="font-size: 14px;">
                <span id="textToCopy">The Westin Surabaya | Pakuwon Mall Jalan, Jl. Raya Lontar No.2, Puncak Indah, Surabaya, East Java 60216</span>
              </p>
            </div>
          </section>
        </div>
      </div>

    </main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="assets/js/script.js"></script>
  </body>
</html>