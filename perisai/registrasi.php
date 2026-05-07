<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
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
  <body>

    <main class="basic-background py-3 position-relative">
      <section class="position-fixed p-0" style="bottom: 1em; right: 1em; z-index: 10;">
        <a href="https://wa.me/6288299881596?text='Saya ingin bertanya seputar event perisai 2023'" class="text-decoration-none text-white">
          <div class="d-flex justify-content-end">
            <div class="cwu btn-shadow" style="box-shadow: 3px 7px 9px 0px #000000;"></div>
          </div>
        </a>
      </section>

      <section class="section-base position-relative bg-transparent d-flex justify-content-between align-items-stretch w-100 px-3 pt-2 mb-5">
        <div class="my-icons">
          <a href="index.php" class="cursor-pointer text-decoration-none d-block">
            <img src="img/Frame 2.png" alt="gambar" class="w-100 h-100 p-0">
          </a>
        </div>
        <div class="img-480-only banner mb-3" style="margin-top: 7em;">
          <img src="img/gambar/perisai-text.png" alt="banner" class="w-100 h-100">
        </div>
        <div class="my-icons px-2">
          <a href="index.php" class="cursor-pointer text-decoration-none d-block">
            <img src="img/Layer 2.png" alt="gambar" class="w-100 h-100 p-0">
          </a>
        </div>
      </section>

      <section class="img-320-only section-base d-flex justify-content-center align-items-center mb-4" style="margin-top: 3em;">
        <div class="banner">
          <img src="img/gambar/perisai-text.png" alt="banner" class="w-100 h-100">
        </div>
      </section>

      <section class="section-base">
        <div class="garis mb-3"></div>
      
        <p class="text-xs mb-4 text-center" style="font-size: clamp(12px,3vw,24px);">
          Beritahu kami apakah anda akan hadir di acara ini.
        </p>
      </section>

      <section class="section-base mb-2">
        <form action="server/register.php" method="post" enctype="multipart/form-data" class="px-2">
          <div class="w-100 overflow-hidden py-2 input-wrapper mb-2" style="border-radius: 0;">
            <input type="text" id="fullname" name="fullname" placeholder="Nama lengkap" class="w-100 bg-transparent input-transparent text-xs" required>
          </div>
          <div class="w-100 overflow-hidden py-2 input-wrapper mb-2" style="border-radius: 0;">
            <input type="text" id="instansi" name="instansi" placeholder="Instansi" class="w-100 bg-transparent input-transparent text-xs" required>
          </div>
          <div class="w-100 overflow-hidden py-2 input-wrapper mb-2" style="border-radius: 0;">
            <input type="email" id="email" name="email" placeholder="Email" class="w-100 bg-transparent input-transparent text-xs" required>
          </div>
          <div class="w-100 overflow-hidden py-2 input-wrapper mb-2" style="border-radius: 0;">
            <input type="tel" id="phone" name="phone" placeholder="No. Telepon" class="w-100 bg-transparent input-transparent text-xs" required>
          </div>

          <div class="mb-3 pt-3">
            <button type="submit" id="register" name="register"  class="bg-transparent text-white text-xs input-wrapper justify-content-center input-transparent text-decoration-none fw-bold mx-auto py-3 px-4" style="border: 4px solid #fff; background: none; box-shadow: 3px 7px 9px 0px #000000; width: min(40%, 30%);">
              Register
            </button>
          </div>

          <div class="mb-3">
            <p class="text-xs mb-3 text-center">Sudah mendaftar ?</p>
            <a href="login.php" class="bg-transparent text-xs input-wrapper justify-content-center input-transparent text-decoration-none fw-bold mx-auto py-3 px-4" style="border: 4px solid #fff; background: none; box-shadow: 3px 7px 9px 0px #000000; width: min(40%, 30%);">
              <div>
                <div  class="d-block text-decoration-none text-white" style="background-image: none;">
                  Login
                </div>
              </div>
            </a>
          </div>
        </form>
      </section>
      
      <!-- <section class="section-base">
        <div class="garis mb-4"></div>
      </section>

      <section class="section-base">
        <h3 class="fs-6 text-white fw-bold">THE WESTIN SURABAYA</h3>
        <p class="text-xs text-white">25-26 October 2023</p>

        <div class="row mx-0">
          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="d-flex align-items-center justify-content-center" style="gap: .5em;">
              <div class="icon-standard">
                <img src="img/gambar/phone-icon.svg" alt="icon" class="w-100 h-100">
              </div>
              <p class="text-xs text-white mb-0">
                +62 882-9988-1596
              </p>
            </div>
          </div>
          
          <div class="col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="d-flex align-items-center justify-content-center" style="gap: .5em;">
              <div class="icon-standard">
                <img src="img/gambar/message-icon.svg" alt="icon" class="w-100 h-100">
              </div>
              <p class="text-xs text-white mb-0">
                dit4bpdpsawit@bpdp.or.id
              </p>
            </div>
          </div>
        </div>
      </section> -->
    </main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  </body>
</html>