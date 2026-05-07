<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
      input {
        padding-left: .75em;
        padding-right: .75em;
      }
      @media (min-width: 720px) {
        input {
          padding-left: 1.25em;
          padding-right: 1.25em;
        }
      }
    </style>
  </head>
  <body class="pb-4" style="background: #e6e6e6">

    <form class="" action="server/login.php" method="post" enctype="multipart/form-data" class="position-relative">
      <section class="position-fixed p-0" style="bottom: 1em; right: 1em; z-index: 10;">
        <a href="https://wa.me/6288299881596?text='Saya ingin bertanya seputar event perisai 2023'" class="text-decoration-none text-white">
          <div class="d-flex justify-content-end">
            <div class="cwu btn-shadow"></div>
          </div>
        </a>
      </section>

      <section class="py-3 mb-2 bg-setengah-hijau" style="border-radius: 0 0 25px 25px;">

        <section class="section-base position-relative bg-transparent d-flex justify-content-between align-items-stretch w-100 px-3 pt-2 mb-2">
          <div class="my-icons">
            <a href="index.php" class="cursor-pointer text-decoration-none d-block">
              <img src="img/Frame 2.png" alt="gambar" class="w-100 h-100 p-0">
            </a>
          </div>
          <div class="img-480-only banner mb-5" style="margin-top: 7em;">
            <img src="img/gambar/perisai-text.png" alt="banner" class="w-100 h-100">
          </div>
          <div class="my-icons px-2">
            <a href="index.php" class="cursor-pointer text-decoration-none d-block">
              <img src="img/Layer 2.png" alt="gambar" class="w-100 h-100 p-0">
            </a>
          </div>
        </section>

        <section class="img-320-only section-base d-flex justify-content-center align-items-center mb-2" style="margin-top: 7em;">
          <div class="banner">
            <img src="img/gambar/perisai-text.png" alt="banner" class="w-100 h-100">
          </div>
        </section>

        <section class="section-base" style="padding-bottom: 3em;">
          <div class="garis mb-3"></div>
        </section>

        <section class="section-base">
          <p class="text-xs mb-5 text-center">
            Silahkan masukkan alamat email anda untuk login
          </p>
        </section>

        <div class="section-base">
          <div class="row mx-0">
            <div class="col-lg-9 col-md-9 col-sm-12 col-12">
              <div class="w-100 overflow-hidden py-2 input-wrapper mb-3" style="border-radius: 0px;">
                <input type="email" id="email" name="email" placeholder="Email" class="w-100 bg-transparent input-transparent text-xs">
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-12 col-12">
            <div class="mb-3 w-100">
              <button id="login" name="login" class="btn-renew text-xs input-wrapper justify-content-center input-transparent text-decoration-none text-white fw-bold mx-auto py-3 px-4" style="background: #005256; box-shadow: 3px 7px 9px 0px #000000;">
                Login
              </button>
            </div>
          </div>
        </div>
      </section>

      <section class="section-base">
        <div class="section-base pt-3 mb-2">
          <div class="px-2 d-flex flex-column justify-content-center align-items-center" style="gap: 1em;">
  
            <div class="mb-3 w-100">
              <p class="text-xs mb-3 text-center" style="color: #005256;">Belum mendaftar?</p>
              <a href="registrasi.php" class="text-xs text-decoration-none input-wrapper input-border justify-content-center fw-bold fw-medium mx-auto py-3 px-4" style="width: min(50%, 50%); background-image: none; color: #005256; border: 4px solid #005256; box-shadow: 3px 7px 9px 0px #00000050;">
                Register
              </a>
            </div>
          </div>
        </div>
      </section>

      <!-- <section class="section-base">
        <div class="garis mb-3" style="border-bottom: 3px solid #005256;"></div>
      </section>

      <section class="section-base">
        <h3 class="fs-6 fw-bold" style="color: #005256;">THE WESTIN SURABAYA</h3>
        <p class="text-xs" style="color: #005256;">25-26 October 2023</p>

        <div class="row mx-0">
          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="d-flex align-items-center justify-content-center" style="gap: .5em;">
              <div class="icon-standard">
                <img src="img/gambar/phone-icon-2.svg" alt="icon" class="w-100 h-100">
              </div>
              <p class="text-xs mb-0" style="color: #005256;">
                +62 882-9988-1596
              </p>
            </div>
          </div>
          
          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="d-flex align-items-center justify-content-center" style="gap: .5em;">
              <div class="icon-standard">
                <img src="img/gambar/message-icon-2.svg" alt="icon" class="w-100 h-100">
              </div>
              <p class="text-xs mb-0" style="color: #005256;">
                dit4bpdpsawit@bpdp.or.id
              </p>
            </div>
          </div>
        </div>
      </section> -->
    
      </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  </body>
</html>