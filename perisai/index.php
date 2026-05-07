<?php
  session_start();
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

      .card {
        box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
        transition: 0.3s;
        width: 30%;
        margin: 2px;
      }

      .card:hover {
        box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);
      }

      .container {
        padding: 2px 16px;
      }

      .container h4 {
        font-size: 18px;
      }

      @media (max-width: 420px) {
        .container h4 {
          font-size: 10px;
        }
      }

      .card img {
        height: 385px;
      }

      @media (max-width: 420px) {
        .card img {
          height: 120px;
        }
      }

      @media (min-width: 421px) {
        .card img {
          height: 166px;
        }
      }

      @media (min-width: 960px) {
        .card img {
          height: 278px;
        }
      }

      @media (min-width: 1200px) {
        .card img {
          height: 288px;
        }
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

        <!-- Modal -->
        <div class="modal fade" id="staticBackdrop3" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl modal-dialog-scrollable overflow-hidden">
            <div class="modal-content">
              <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">E-BOOK</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
              <main class="py-3" style="min-height: 100vh;">

              <!-- <section class="px-2 text-start">
                <button class="bg-transparent input-transparent input-wrapper h-100 ml-2 mt-2" style="background-image: none; border-radius: 0;" onclick="history.back()">
                  <div class="my-icons px-2">
                    <img src="img/gambar/back-button.svg" alt="icon-back" class="w-100 h-100">
                  </div>
                </button>
              </section> -->

              <section class="section-base mb-5 overflow-hidden" style="padding: 0 clamp(1em, 3vw, 5%); height: calc(100vh - 94px);">
                <div class="myScrollbar w-100 h-100" style="overflow-y: auto;">
                  <div class="row mx-0">
                    <?php //while($val = mysqli_fetch_assoc($query)) : ?>
                      <div class="col-lg-3 col-md-3 col-sm-4 col-12 card">
                        <a href="https://ebook.perisai2023.id/Buku Ringkasan GRS 2015.pdf" download="Buku Ringkasan GRS 2015.pdf" class="d-block w-100 h-100 py-3 cursor-pointer text-decoration-none">
                          <div class="w-100 h-100 overflow-hidden">
                            <img src="img/ebook/ebook-thumb-2015.png" class="w-100 h-80" />
                            <div class="container">
                              <h4><b>2015</b></h4>
                            </div>
                          </div>
                        </a>
                      </div>

                      <div class="col-lg-3 col-md-3 col-sm-4 col-12 card">
                        <a href="https://ebook.perisai2023.id/Buku Ringkasan GRS 2016.pdf" download="Buku Ringkasan GRS 2016.pdf" class="d-block w-100 h-100 py-3 cursor-pointer text-decoration-none">
                          <div class="w-100 h-100 overflow-hidden">
                            <img src="img/ebook/ebook-thumb-2016.png" class="w-100 h-80" />
                            <div class="container">
                              <h4><b>2016</b></h4>
                            </div>
                          </div>
                        </a>
                      </div>

                      <div class="col-lg-3 col-md-3 col-sm-4 col-12 card">
                        <a href="https://ebook.perisai2023.id/Buku Ringkasan GRS 2018.pdf" download="Buku Ringkasan GRS 2018.pdf" class="d-block w-100 h-100 py-3 cursor-pointer text-decoration-none">
                          <div class="w-100 h-100 overflow-hidden">
                            <img src="img/ebook/ebook-thumb-2018.png" class="w-100 h-80" />
                            <div class="container">
                              <h4><b>2018</b></h4>
                            </div>
                          </div>
                        </a>
                      </div>

                      <div class="col-lg-3 col-md-3 col-sm-4 col-12 card">
                        <a href="https://ebook.perisai2023.id/Buku Ringkasan GRS 2019.pdf" download="Buku Ringkasan GRS 2019.pdf" class="d-block w-100 h-100 py-3 cursor-pointer text-decoration-none">
                          <div class="w-100 h-100 overflow-hidden">
                            <img src="img/ebook/ebook-thumb-2019.png" class="w-100 h-80" />
                            <div class="container">
                              <h4><b>2019</b></h4>
                            </div>
                          </div>
                        </a>
                      </div>

                      <div class="col-lg-3 col-md-3 col-sm-4 col-12 card">
                        <a href="https://ebook.perisai2023.id/Buku Ringkasan GRS 2020.pdf" download="Buku Ringkasan GRS 2020.pdf" class="d-block w-100 h-100 py-3 cursor-pointer text-decoration-none">
                          <div class="w-100 h-100 overflow-hidden">
                            <img src="img/ebook/ebook-thumb-2020.png" class="w-100 h-80" />
                            <div class="container">
                              <h4><b>2020</b></h4>
                            </div>
                          </div>
                        </a>
                      </div>

                      <div class="col-lg-3 col-md-3 col-sm-4 col-12 card">
                        <a href="https://ebook.perisai2023.id/Buku Ringkasan GRS 2021.pdf" download="Buku Ringkasan GRS 2021.pdf" class="d-block w-100 h-100 py-3 cursor-pointer text-decoration-none">
                          <div class="w-100 h-100 overflow-hidden">
                            <img src="img/ebook/ebook-thumb-2021.png" class="w-100 h-80" />
                            <div class="container">
                              <h4><b>2021</b></h4>
                            </div>
                          </div>
                        </a>
                      </div>

                      <div class="col-lg-3 col-md-3 col-sm-4 col-12 card">
                        <a href="https://ebook.perisai2023.id/Buku Ringkasan GRS 2022.pdf" download="Buku Ringkasan GRS 2022.pdf" class="d-block w-100 h-100 py-3 cursor-pointer text-decoration-none">
                          <div class="w-100 h-100 overflow-hidden">
                            <img src="img/ebook/ebook-thumb-2022.png" class="w-100 h-80" />
                            <div class="container">
                              <h4><b>2022</b></h4>
                            </div>
                          </div>
                        </a>
                      </div>

                      <div class="col-lg-3 col-md-3 col-sm-4 col-12 card">
                        <a href="https://ebook.perisai2023.id/Buku Ringkasan GRS 2023.pdf" download="Buku Ringkasan GRS 2023.pdf" class="d-block w-100 h-100 py-3 cursor-pointer text-decoration-none">
                          <div class="w-100 h-100 overflow-hidden">
                            <img src="img/ebook/ebook-thumb-2023.png" class="w-100 h-80" />
                            <div class="container">
                              <h4><b>2023</b></h4>
                            </div>
                          </div>
                        </a>
                      </div>
                    <?php //endwhile; ?>
                  </div>
                </div>

                <p class="text-white mb-0" style="font-size: clamp(12px, 3vw, 14px)">*Anda hanya bisa melakukan vote sebanyak 1x.</p>
              </section>

              </main>
              </div>
            </div>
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
                <!-- <div class="w-100 h-100 row mx-0 justify-content-center align-items-center">
                  <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="d-flex align-items-center h-100">
                      <div class="d-flex align-items-center justify-content-end h-100">
                        <div class="w-100 h-100 padding-rec">
                          <img src="img/gambar/bg-kota.svg" alt="gambar" class="w-100 h-100">
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="d-flex align-items-center">
                      <div>
                        <h3 class="text-special mb-1 text-white" style="font-size: clamp(1em,7vw,4em);">PEKAN RISET SAWIT</h3>
                        <h3 class="text-special mb-1 text-white" style="font-size: clamp(1em,7vw,4em);">INDONESIA TAHUN 2023</h3>
                        <p class="fw-bold text-white text-start" style="font-size: clamp(.5em,2vw,1em);">THE WESTIN SURABAYA <span class="fw-normal">25-26 OCTOBER 2023</span></p>
                      </div>
                    </div>
                  </div>
                </div> -->
                <div class="w-100 h-100 slideshow-img-1"></div>
              </div>
              <div class="carousel-item h-100">
                <!-- <div class="w-100 h-100">
                  <div style="padding: clamp(.5em, 1em, 1.5em) clamp(1em, 100%, 9%)">
                    <h3 class="text-white mb-4" style="font-size: clamp(1em,3vw,3em);">Tentang Perisai 2023</h3>
                    <p class="text-white mb-3 text-start" style="font-size: clamp(-0.17em,3vw,1.2em);">
                      Pekan Riset Sawit Indonesia (Perisai) merupakan sarana untuk mempertemukan Peneliti dengan Pelaku di Industri sawit termasuk pemerintah sebagai pengambil kebijakan. 
                      Dalam acara ini dibuka ruang diskusi antara peneliti dengan stakeholder sawit dan lebih lanjut jika diperlukan akan disiapkan business matching antara peneliti dengan stakeholder industri sawit. 
                      Kegiatan ini mencakup pemaparan hasil riset di bidang budidaya / lahan / tanah, pasca panen, biomaterial, bioenergi, pangan / kesehatan, pengelolaan limbah / lingkungan dan sosial ekonomi / manajemen / ICT.
                    </p>
                    <p class="text-white mb-3 text-start" style="font-size: clamp(-0.17em,3vw,1.2em);">
                      Tahun 2023 ini, kegiatan Perisai akan diadakan kembali dengan semangat untuk mendukung tema “Reinforcing Palm Oil Industry in Combating Global Challenges through Technological Innovation”. 
                      Kegiatan Pekan Riset Sawit Indonesia dimaksudkan untuk melakukan diseminasi hasil penelitian dan pengembangan kepada para pelaku industri termasuk UMKM dan Koperasi. 
                      Diharapkan dari hasil diseminasi ini akan terjadi pemanfaatan hasil riset oleh industri dan pelaku usaha termasuk kerjasama untuk mendorong serta mempercepat proses kesiapan produk riset untuk memasuki tahap komersialisasi
                    </p>
                    <p class="text-white mb-3 text-start" style="font-size: clamp(-0.17em,3vw,1.2em);">
                      Mari hadiri dan saksikanlah Pekan Riset Sawit Indonesia (PERISAI) 2023 untuk mengetahui berbagai manfaat hasil riset sawit, Ada juga berbagai kemeriahan lainnya dalam rangkaian agenda acara ini.
                    </p>
                  </div>
                </div> -->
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

        <div class="mb-0">
          <div class="background-banner-event pb-4">
            <section class="py-5 position-relative">
              <!-- <nav class="d-flex justify-content-between p-0 pt-4">
                <div class="logos-wrapper">
                  <img src="img/gambar/logo-kementrian-white.png" alt="gambar" class="w-100 h-100">
                </div>
                <div class="logos-wrapper px-2">
                  <img src="img/gambar/logo-sawit-white.png" alt="gambar" class="w-100 h-100">
                </div>
              </nav> -->

              <div class="row align-items-center mx-0 py-5">
                <div class="col-lg-3 col-md-3 col-sm-12 col-12">
                  <div class="d-flex align-items-center justify-content-center flex-column mx-0">
                    <div class="w-100">
                      <p class="text-xs text-white">Agenda</p>
                      <div class="d-flex align-items-center justify-content-center pb-3">
                        <button type="button" data-bs-toggle="modal" data-bs-target="#staticBackdrop" class="bg-white w-100 px-3 py-2 w-50 btn-shadow" style="border-radius: 30px; border: none; outline: none;" style="margin-bottom: 1em; box-shadow: 3px 7px 9px 0px #000000;">
                          <div class="d-block text-decoration-none text-base fw-bold" style="color: #005256; font-size: clamp(1em,5vw,2em)">
                            Day 1
                          </div>
                        </button>
                      </div>
                    </div>
                    <div class="w-100">
                      <div class="d-flex align-items-center justify-content-center pb-3">
                        <button type="button" data-bs-toggle="modal" data-bs-target="#staticBackdrop2" class="bg-white w-100 px-3 py-2 w-50" style="border-radius: 30px; border: none; outline: none;" style="margin-bottom: 1em; box-shadow: 3px 7px 9px 0px #000000;">
                          <div class="d-block text-decoration-none text-base fw-bold" style="color: #005256; font-size: clamp(1em,5vw,2em)">
                            Day 2
                          </div>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                  <section class="section-base d-flex justify-content-center align-items-center mb-4 p-0 pt-4">
                    <div class="col-lg-8">
                      <img src="img/gambar/icon-neon.svg" alt="gambar" class="w-100 h-100">
                    </div>
                  </section>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-12 col-12">
                  <div class="d-flex align-items-center justify-content-center flex-column mx-0">
                    <div class="w-100 pb-2">
                      <p class="text-xs text-white">Daftar akun baru ?</p>
                      <button type="button" class="bg-transparent w-100 px-3 py-2 w-50" style="border-radius: 30px; border: 2px solid #fff; outline: none; margin-bottom: 1em; box-shadow: 3px 7px 9px 0px #000000;">
                        <a href="registrasi.php" class="d-block text-decoration-none text-base fw-semibold" style="color: #fff; font-size: clamp(1em,5vw,2em)">
                          Register
                        </a>
                      </button>
                    </div>
                    <div class="w-100 pb-2">
                      <p class="text-xs text-white">Unduh e-Book</p>
                      <button type="button" data-bs-toggle="modal" data-bs-target="#staticBackdrop3" class="bg-transparent w-100 px-3 py-2 w-50" style="border-radius: 30px; border: 2px solid #fff; outline: none; margin-bottom: 1em; box-shadow: 3px 7px 9px 0px #000000;">
                        <div class="d-block text-decoration-none text-base fw-semibold" style="color: #fff; font-size: clamp(1em,5vw,2em)">
                          E-Book
                        </div>
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- <section class="section-base d-flex justify-content-center align-items-center mb-4 p-0 pt-4">
                <div class="banner banner-lp">
                  <img src="img/gambar/icon-neon.svg" alt="gambar" class="w-100 h-100">
                </div>
              </section>

              <p class="text-center text-white text-xs">Agenda Acara</p>

              <div class="row mx-0">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                  <div class="d-flex align-items-center justify-content-center pb-3">
                    <button type="button" class="bg-white px-3 py-2 w-50" style="border-radius: 30px; border: none; outline: none;">
                      <a href="day-1.php" target="_blank" class="d-block text-decoration-none text-base fw-bold" style="color: #005256; font-size: clamp(1em,5vw,2em)">
                        Day 1
                      </a>
                    </button>
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                  <div class="d-flex align-items-center justify-content-center pb-3">
                    <button type="button" class="bg-white px-3 py-2 w-50" style="border-radius: 30px; border: none; outline: none;">
                      <a href="day-2.php" target="_blank" class="d-block text-decoration-none text-base fw-bold" style="color: #005256; font-size: clamp(1em,5vw,2em)">
                        Day 2
                      </a>
                    </button>
                  </div>
                </div>
              </div>

              <div class="row mx-0">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12 pb-2">
                  <p class="text-xs text-white">Daftar akun baru ?</p>
                  <button type="button" class="bg-transparent px-3 py-2 w-50" style="border-radius: 30px; border: 2px solid #fff; outline: none;">
                    <a href="registrasi.php" class="d-block text-decoration-none text-base fw-semibold" style="color: #fff; font-size: clamp(1em,5vw,2em)">
                      Register
                    </a>
                  </button>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12 pb-2">
                  <p class="text-xs text-white">Unduh e-Book</p>
                  <button type="button" class="bg-transparent px-3 py-2 w-50" style="border-radius: 30px; border: 2px solid #fff; outline: none;">
                    <a href="#" class="d-block text-decoration-none text-base fw-semibold" style="color: #fff; font-size: clamp(1em,5vw,2em)">
                      E-Book
                    </a>
                  </button>
                </div>
              </div> -->
            </section>
          </div>
        </div>
      </section>

      <section class="p-0">
        <div class="bg-white pb-4 pt-2" style="min-height: 100vh;">
          <section class="pt-1 position-relative pt-4">
            
            <h3 id="faq" class="text-dark text-special fw-bold text-center mb-4" style="font-family: 'montserrat';">
              Frequently Asked Questions (F.A.Q.)
            </h3>

            <div class="accordion" id="accordionExample" style="--bs-accordion-bg: #ffffff50;">
              <div class="accordion-item" style="border: none; border-bottom: var(--bs-accordion-border-width) solid var(--bs-accordion-border-color);">
                <h2 class="accordion-header">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    <strong>1. Apa itu PERISAI 2023?</strong>
                  </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    <p class="text-dark text-start">                
                      PERISAI (Pekan Riset Sawit Indonesia) merupakan acara yang diselenggarakan oleh Badan Pengelola Dana Perkebunan Kelapa Sawit dalam rangka memperkenalkan hasil riset kepada seluruh stakeholder kelapa sawit (Pemerintah, Swasta, Asosiasi, Industri di Bidang Kelapa Sawit dan turunannya serta industri lainnya yang terkait, dan masyarakat umum). 
                      Tema PERISAI 2023 yaitu “Reinforcing Palm Oil Industry in Combating Global Challenges through Technological Innovation".
                    </p>
                  </div>
                </div>
              </div>
              <div class="accordion-item" style="border: none; border-bottom: var(--bs-accordion-border-width) solid var(--bs-accordion-border-color);">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    <strong>2. Kapan acara PERISAI 2023 dilaksanakan?</strong>
                  </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    <p class="text-dark text-start">                
                      PERISAI 2023 akan dilaksanakan selama 2 (dua) hari, pada tanggal 25 dan 26 Oktober 2023 bertempat di: Hotel Westin, Surabaya, Jawa Timur.
                      Tema PERISAI 2023 yaitu “Reinforcing Palm Oil Industry in Combating Global Challenges through Technological Innovation".
                    </p>
                  </div>
                </div>
              </div>
              <div class="accordion-item" style="border: none; border-bottom: var(--bs-accordion-border-width) solid var(--bs-accordion-border-color);">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    <strong>3. Kegiatan apa saja yang ada dalam PERISAI 2023?</strong>
                  </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    <p class="text-dark text-start">
                      Pada hari pertama, akan dilaksanakan opening ceremony dengan menghadirkan keynote speaker Menteri Koordinator Bidang Perekonomian* dan Menteri Perindustrian*. 
                      Kemudian, dilanjutkan dengan Plenary Session terkait dengan beberapa fokus riset, antara lain:
                    </p>

                    <ol>
                      <li>
                        <p class="text-dark text-start mb-1">
                          Bioenergi
                        </p>
                        <p class="text-dark text-start">
                          Topik: “Peran Industri Sawit dalam Mengdukung Kemandirian Energi”
                        </p>
                      </li>
                      <li>
                        <p class="text-dark text-start mb-1">
                          Lingkungan
                        </p>
                        <p class="text-dark text-start">
                          Topik: “Pengelolaan Limbah Kelapa Sawit dan Mitigasi Emisi”
                        </p>
                      </li>
                      <li>
                        <p class="text-dark text-start mb-1">
                          Biomaterial
                        </p>
                        <p class="text-dark text-start">
                          Topik: “Biomaterial Sawit dalam Mendukung Ekonomi Kreatif”
                        </p>
                      </li>
                      <li>
                        <p class="text-dark text-start mb-1">
                          Budidaya
                        </p>
                        <p class="text-dark text-start">        
                          Topik: “Solusi Hambatan Abiotik dan Penyehatan Tanaman Kelapa Sawit”
                        </p>
                      </li>
                      <li>
                        <p class="text-dark text-start mb-1">
                          Pangan dan Kesehatan
                        </p>
                        <p class="text-dark text-start">        
                          Topik: “Food and cosmetics" Ingridients and its Safety”
                        </p>
                      </li>
                      <li>
                        <p class="text-dark text-start mb-1">
                          Sosial/Ekonomi/Manajemen/Pasar/ICT
                        </p>
                        <p class="text-dark text-start">        
                          Topik: “Penguatan Industri Sawit dari Aspek Daya Saing dan Keberlanjutan”
                        </p>
                      </li>
                    </ol>

                    <p class="text-dark text-start">
                      Disamping itu, terdapat juga Exhibition yang menampilkan beberapa stan hasil riset sawit BPDPKS baik berupa poster ilmiah maupun prototype produk hasil inovasi dan stan dari industri.
                      Pengunjung dapat melihat juga demo produk hasil riset kelapa sawit.
                    </p>
                  </div>
                </div>
              </div>
              <div class="accordion-item" style="border: none; border-bottom: var(--bs-accordion-border-width) solid var(--bs-accordion-border-color);">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapseTwo">
                    <strong>4. Apakah dari pihak industri yang hadir bisa melakukan kerjasama terkait produk hasil penelitian?</strong>
                  </button>
                </h2>
                <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    <p class="text-dark text-start">                
                      Sangat bisa, pihak industri dan pihak peneliti bisa berkoordinasi langsung untuk bekerja sama pada tahap komersialisasi hasil risetnya. 
                      Acara ini dapat dijadikan “Business Matching” antara inventor dan investor.
                    </p>
                  </div>
                </div>
              </div>
              <div class="accordion-item" style="border: none; border-bottom: var(--bs-accordion-border-width) solid var(--bs-accordion-border-color);">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapseTwo">
                    <strong>5. Apa saja step yang harus dilakukan jika ingin melakukan kerjasama?</strong>
                  </button>
                </h2>
                <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    <p class="text-dark text-start">                
                      Kami dari BPDPKS akan membantu menghubungkan pihak perusahaan dengan peneliti, 
                      untuk teknis lebih lanjutnya dapat dikoordinasikan langsung dengan peneliti.
                    </p>
                  </div>
                </div>
              </div>
              <div class="accordion-item" style="border: none; border-bottom: var(--bs-accordion-border-width) solid var(--bs-accordion-border-color);">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapseTwo">
                    <strong>6. Apakah ada biaya pendaftaran untuk menjadi peserta PERISAI 2023?</strong>
                  </button>
                </h2>
                <div id="collapse6" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    <p class="text-dark text-start">                
                      Tidak ada biaya pendaftaran (Gratis).
                      Pengunjung perlu melakukan registrasi pada website www.perisai2023.id dan mengikuti langkah-langkahnya.
                    </p>
                  </div>
                </div>
              </div>
              <div class="accordion-item" style="border: none; border-bottom: var(--bs-accordion-border-width) solid var(--bs-accordion-border-color);">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapseTwo">
                    <strong>7. Apakah PERISAI 2023 dapat dihadiri di salah satu hari saja?</strong>
                  </button>
                </h2>
                <div id="collapse7" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    <p class="text-dark text-start">                
                      Bisa. Namun topik di setiap plenary session begitu menarik sehingga sangat disayangkan apabila Saudara hadir hanya di salah satu hari saja.
                    </p>
                  </div>
                </div>
              </div>
              <div class="accordion-item" style="border: none; border-bottom: var(--bs-accordion-border-width) solid var(--bs-accordion-border-color);">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapseTwo">
                    <strong>8. Apakah industri/akademisi/asosiasi yang tidak terdapat pada Undangan dapat menghadiri acara?</strong>
                  </button>
                </h2>
                <div id="collapse8" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    <p class="text-dark text-start">                
                      PERISAI 2023 terbuka untuk umum, 
                      termasuk industri/akademisi/asosiasi dan masyarakat yang memiliki minat terhadap kemajuan ilmu pengetahuan, 
                      teknologi dan inovasi di bidang kelapa sawit. 
                      Anda dapat menghadiri acara dengan cara registrasi terlebih dahulu pada website <strong>www.perisai2023.id</strong> dan mengikuti langkah-langkahnya.
                    </p>
                  </div>
                </div>
              </div>
              <div class="accordion-item" style="border: none; border-bottom: var(--bs-accordion-border-width) solid var(--bs-accordion-border-color);">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapseTwo">
                    <strong>9. Apa saja yang perlu dipersiapkan untuk menghadiri acara?</strong>
                  </button>
                </h2>
                <div id="collapse9" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    <p class="text-dark text-start">                
                      Anda dapat mempersiapkan diri selayaknya menghadiri seminar dan berpartisipasi aktif di setiap agendanya. 
                      Terdapat doorprize bagi peserta yang beruntung.
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <section class="p-0">
              <!-- <div class="mb-4">
                <p class="text-xs text-white text-start mb-0">
                  <strong>1. Apa itu PERISAI 2023?</strong>
                </p>
                <p class="text-xs text-white text-start">                
                  PERISAI (Pekan Riset Sawit Indonesia) merupakan acara yang diselenggarakan oleh Badan Pengelola Dana Perkebunan Kelapa Sawit dalam rangka memperkenalkan hasil riset kepada seluruh stakeholder kelapa sawit (Pemerintah, Swasta, Asosiasi, Industri di Bidang Kelapa Sawit dan turunannya serta industri lainnya yang terkait, dan masyarakat umum). 
                  Tema PERISAI 2023 yaitu “Reinforcing Palm Oil Industry in Combating Global Challenges through Technological Innovation".
                </p>
              </div> -->

              <!-- <div class="mb-4">
                <p class="text-xs text-white text-start mb-0">
                  <strong>2. Kapan acara PERISAI 2023 dilaksanakan?</strong>
                </p>
                <p class="text-xs text-white text-start">                
                  PERISAI 2023 akan dilaksanakan selama 2 (dua) hari, pada tanggal 25 dan 26 Oktober 2023 bertempat di: Hotel Westin, Surabaya, Jawa Timur.
                  Tema PERISAI 2023 yaitu “Reinforcing Palm Oil Industry in Combating Global Challenges through Technological Innovation".
                </p>
              </div> -->

              <!-- <div class="mb-4">
                <p class="text-xs text-white text-start mb-0">
                  <strong>3. Kegiatan apa saja yang ada dalam PERISAI 2023?</strong>
                </p>
                <p class="text-xs text-white text-start">
                  Pada hari pertama, akan dilaksanakan opening ceremony dengan menghadirkan keynote speaker Menteri Koordinator Bidang Perekonomian* dan Menteri Perindustrian*. 
                  Kemudian, dilanjutkan dengan Plenary Session terkait dengan beberapa fokus riset, antara lain:
                </p>

                <ol>
                  <li>
                    <p class="text-xs text-white text-start mb-1">
                      Bioenergi
                    </p>
                    <p class="text-xs text-white text-start">
                      Topik: “Peran Industri Sawit dalam Mengdukung Kemandirian Energi”
                    </p>
                  </li>
                  <li>
                    <p class="text-xs text-white text-start mb-1">
                      Lingkungan
                    </p>
                    <p class="text-xs text-white text-start">
                      Topik: “Pengelolaan Limbah Kelapa Sawit dan Mitigasi Emisi”
                    </p>
                  </li>
                  <li>
                    <p class="text-xs text-white text-start mb-1">
                      Biomaterial
                    </p>
                    <p class="text-xs text-white text-start">
                      Topik: “Biomaterial Sawit dalam Mendukung Ekonomi Kreatif”
                    </p>
                  </li>
                  <li>
                    <p class="text-xs text-white text-start mb-1">
                      Budidaya
                    </p>
                    <p class="text-xs text-white text-start">        
                      Topik: “Solusi Hambatan Abiotik dan Penyehatan Tanaman Kelapa Sawit”
                    </p>
                  </li>
                  <li>
                    <p class="text-xs text-white text-start mb-1">
                      Pangan dan Kesehatan
                    </p>
                    <p class="text-xs text-white text-start">        
                      Topik: “Food and cosmetics" Ingridients and its Safety”
                    </p>
                  </li>
                  <li>
                    <p class="text-xs text-white text-start mb-1">
                      Sosial/Ekonomi/Manajemen/Pasar/ICT
                    </p>
                    <p class="text-xs text-white text-start">        
                      Topik: “Penguatan Industri Sawit dari Aspek Daya Saing dan Keberlanjutan”
                    </p>
                  </li>
                </ol>
                
                <p class="text-xs text-white text-start">
                  Disamping itu, terdapat juga Exhibition yang menampilkan beberapa stan hasil riset sawit BPDPKS baik berupa poster ilmiah maupun prototype produk hasil inovasi dan stan dari industri.
                  Pengunjung dapat melihat juga demo masak menggunakan minyak makan sehat.
                </p>
              </div> -->
                
              <!-- <div class="mb-4">
                <p class="text-xs text-white text-start mb-0">
                  <strong>4. Apakah dari pihak industri yang hadir bisa melakukan kerjasama terkait produk hasil penelitian?</strong>
                </p>
                <p class="text-xs text-white text-start">                
                  Sangat bisa, pihak industri dan pihak peneliti bisa berkoordinasi langsung untuk bekerja sama pada tahap komersialisasi hasil risetnya. 
                  Acara ini dapat dijadikan “Business Matching” antara inventor dan investor.
                </p>
              </div> -->

              <!-- <div class="mb-4">
                <p class="text-xs text-white text-start mb-0">
                  <strong>5. Apa saja step yang harus dilakukan jika ingin melakukan kerjasama?</strong>
                </p>
                <p class="text-xs text-white text-start">                
                  Kami dari BPDPKS akan membantu menghubungkan pihak perusahaan dengan peneliti, 
                  untuk teknis lebih lanjutnya dapat dikoordinasikan langsung dengan peneliti.
                </p>
              </div> -->

              <!-- <div class="mb-4">
                <p class="text-xs text-white text-start mb-0">
                  <strong>6. Apakah ada biaya pendaftaran untuk menjadi peserta PERISAI 2023?</strong>
                </p>
                <p class="text-xs text-white text-start">                
                  Tidak ada biaya pendaftaran (Gratis).
                  Pengunjung perlu melakukan registrasi pada website www.perisai2023.id dan mengikuti langkah-langkahnya.
                </p>
              </div> -->

              <!-- <div class="mb-4">
                <p class="text-xs text-white text-start mb-0">
                  <strong>7. Apakah PERISAI 2023 dapat dihadiri di salah satu hari saja?</strong>
                </p>
                <p class="text-xs text-white text-start">                
                  Bisa. Namun topik di setiap plenary session begitu menarik sehingga sangat disayangkan apabila Saudara hadir hanya di salah satu hari saja.
                </p>
              </div> -->

              <!-- <div class="mb-4">
                <p class="text-xs text-white text-start mb-0">
                  <strong>8. Apakah industri/akademisi/asosiasi yang tidak terdapat pada Undangan dapat menghadiri acara?</strong>
                </p>
                <p class="text-xs text-white text-start">                
                  PERISAI 2023 terbuka untuk umum, 
                  termasuk industri/akademisi/asosiasi dan masyarakat yang memiliki minat terhadap kemajuan ilmu pengetahuan, 
                  teknologi dan inovasi di bidang kelapa sawit. 
                  Anda dapat menghadiri acara dengan cara registrasi terlebih dahulu pada website <strong>www.perisai2023.id</strong> dan mengikuti langkah-langkahnya.
                </p>
              </div> -->

              <!-- <div class="mb-4">
                <p class="text-xs text-white text-start mb-0">
                  <strong>9. Apa saja yang perlu dipersiapkan untuk menghadiri acara?</strong>
                </p>
                <p class="text-xs text-white text-start">                
                  Anda dapat mempersiapkan diri selayaknya menghadiri seminar dan berpartisipasi aktif di setiap agendanya. 
                  Terdapat doorprize bagi peserta yang beruntung.
                </p>
              </div> -->
              
            </section>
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