<?php
  include('server/koneksi.php');
  $query = mysqli_query($conn, "SELECT * FROM posters");
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perisai 2023</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
      .carousel-control-next {
        justify-content: end;
        padding-right: .5em;
      }
      .carousel-control-prev {
        justify-content: start;
        padding-left: .5em;
      }

      /* manipulasi css bootstrap */
      .accordion-button:not(.collapsed) {
        background-color: #005256;
        color: #ffffff;
      }
      .accordion-button:focus {
        z-index: 3;
        border-color: #005256;
        outline: 0;
        box-shadow: 0 0 0 .25rem #00525625;
      }
    </style>
  </head>
  <body class="bg-white" style="background-image: none;">

    <header class="header-client">
      <nav class="d-flex justify-content-between align-items-center py-4 mb-3">
        <!-- <div style="padding: 0 4em 0 0;">
          <h3 class="text-special">PEKAN RISET SAWIT INDONESIA</h3>
        </div> -->
        <div class="d-flex align-items-center" style="gap: .5em">
          <div class="logos-wrapper">
            <img src="img/gambar/logo-kementrian-black.png" alt="logo" class="w-100 h-100">
          </div>
          <div class="logos-wrapper px-2">
            <img src="img/gambar/logo-sawit-black.png" alt="logo" class="w-100 h-100">
          </div>
        </div>

        <div class="bar-menu">
          <button type="button" class="bg-white" style="border: none; outline: none;" data-sidebar="sidebar-button">
            <div class="my-icons">
              <img src="img/burger-menu.svg" alt="icon" class="w-100 h-100">
            </div>
          </button>
        </div>
        <div class="menu-device-only">
          <a class="nav-link p-2 fw-semibold" href="#">Home</a>
          <?php
            // handle users hasn't login
            if(!isset($_SESSION['email']) || empty($_SESSION['email']) || $_SESSION['email'] === "") :
          ?>
            <a class="nav-link p-2 fw-semibold" href="login.php">Login</a>
            <a class="nav-link p-2 fw-semibold" href="registrasi.php">Register</a>
          <?php else : ?>
            <a class="nav-link p-2 fw-semibold" href="home.php">User Page</a>
          <?php endif; ?>

          <a class="nav-link p-2 fw-semibold" href="#faq">F.A.Q</a>
        </div>
      </nav>
      
      <section class="sidebar" data-sidebar="sidebar-content">
        <div class="d-flex flex-column" style="gap: 1em;">
          <a class="nav-link p-2 fw-semibold" href="#">Home</a>
          <?php
            // handle users hasn't login
            if(!isset($_SESSION['email']) || empty($_SESSION['email']) || $_SESSION['email'] === "") :
          ?>
            <a class="nav-link p-2 fw-semibold" href="login.php">Login</a>
            <a class="nav-link p-2 fw-semibold" href="registrasi.php">Register</a>
          <?php else : ?>
            <a class="nav-link p-2 fw-semibold" href="home.php">User Page</a>
          <?php endif; ?>

          <a class="nav-link p-2 fw-semibold" href="#faq" data-scroll="faq">F.A.Q</a>

        </div>
      </section>
    </header>

    <main class="position-relative">

    <section class="position-fixed p-0" style="bottom: 1em; right: 1em; z-index: 10;">
      <a href="https://wa.me/6288299881596?text='Saya ingin bertanya seputar event perisai 2023'" class="text-decoration-none text-white">
        <div class="d-flex justify-content-end">
          <div class="cwu btn-shadow"></div>
        </div>
      </a>
    </section>

      <section class="p-0">
        <div class="p-0">
          <div id="carouselExampleAutoplaying" class="carousel slide aspect-responsive bg-banner" data-bs-ride="carousel" data-gue="carousel">
            <div class="carousel-inner h-100">
              <div class="carousel-item h-100 active">
                <div class="w-100 h-100 slideshow-img-1"></div>
              </div>
              <div class="carousel-item h-100">
                <div class="w-100 h-100 slideshow-img-2"></div>
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev" data-gue="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next" data-gue="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>

        <div class="mb-0 p-0 kelapa-client overflow-hidden" style="max-height: 140px;">
          <img src="img/gambar/bg-kelapa.png" alt="gambar" class="w-100 h-100" style="object-fit: cover;">
        </div>
      </section>

      <section class="p-0">
        <div class="bg-white pb-4 pt-2" style="min-height: 100vh;">
          <section class="pt-1 position-relative pt-4">
            
            <h3 id="faq" class="text-dark text-special fw-bold text-center mb-4" style="font-family: 'montserrat';">
              List Of Contents
            </h3>

            <p class="mb-4 text-start text-xs text-dark" style="line-height: normal;">
              Silahkan klik tombol " &raquo; " untuk menuju poster.
            </p>

            <div class="text-start mb-4">
              <?php while($val = mysqli_fetch_assoc($query)) : ?>
                <div class="d-flex align-items-center p-2">
                  <div>
                    <p class="mb-0 text-xs text-dark fw-semibold" style="line-height: normal;">
                      <?= $val['nama'] ?>
                    </p>
                    <p class="mb-0 text-xs text-dark" style="line-height: normal;">
                      Lorem ipsum, dolor sit amet consectetur adipisicing elit. Illum, adipisci magni quasi doloremque ipsam architecto 
                      vitae quam hic expedita enim voluptatem saepe ab cumque nisi consectetur quo dignissimos,
                    </p>
                  </div>
                  <a href="#<?= $val['id_poster'] ?>" class="text-decoration-none text-dark">
                    <div class="d-flex justify-content-end">
                      <div class="my-icons px-2 btn-shadow">
                        <div class="d-flex align-items-center justify-content-center w-100 h-100">
                          <p class="mb-0" style="font-size: clamp(1.5em,3vw,3em); height: fit-content;">&raquo;</p>
                        </div>
                      </div>
                    </div>
                  </a>
                </div>
              <?php endwhile ?>
            </div>

            <div class="section-base text-start">
              <?php mysqli_data_seek($query, 0); // Mengatur pointer data kembali ke awal ?>
              <?php while($res = mysqli_fetch_assoc($query)) : ?>
                <div class="d-flex flex-column justify-content-center align-items-center p-2 mb-4 btn-shadow" style="border-radius: 25px;" id="<?= $res['id_poster'] ?>">
                  <div class="col-lg-8 col-md-8 col-sm-8 col-8 mb-4">
                    <img src="img/poster-vote/<?= $res['imgposter'] ?>" alt="poster" class="w-100">
                  </div>
                  <p class="mb-0 text-xs text-dark" style="line-height: normal;">
                    <?= $res['nama'] ?>
                  </p>
                  <div class="garis w-75" style="border-bottom: 2px solid #005256;"></div>
                  <div class="col-lg-4 col-md-4 col-sm-6 col-6">
                    <img src="qr_codes/poster/<?= $res['imgqrcode'] ?>" alt="poster" class="w-100">
                  </div>
                </div>
              <?php endwhile ?>
            </div>
          </section>
        </div>
      </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script>
      const prev = document.querySelector('[data-gue="prev"]');
      const next = document.querySelector('[data-gue="next"]');
      const carouselWrapper = document.querySelector('[data-gue="carousel"]');

      carouselWrapper.addEventListener('mouseleave', function() {
        prev.style.opacity = 0
        next.style.opacity = 0
      });

      carouselWrapper.addEventListener('mouseenter', function() {
        prev.style.opacity = 1
        next.style.opacity = 1
      });




      const buttonSidebar = document.querySelector('[data-sidebar="sidebar-button"]');
      const contentSidebar = document.querySelector('[data-sidebar="sidebar-content"]');
      const buttonScroll = document.querySelector('[data-scroll="faq"]');
      let handleCloseSidebar = false;

      buttonSidebar.addEventListener('click', function() {
        if(!handleCloseSidebar) {
          contentSidebar.classList.add('sidebar-active');
          handleCloseSidebar = true
        } else {
          contentSidebar.classList.remove('sidebar-active');
          handleCloseSidebar = false
        }
      });

      buttonScroll.addEventListener('click', function() {
        contentSidebar.classList.remove('sidebar-active');
        handleCloseSidebar = false
      })
    </script>
  </body>
</html>