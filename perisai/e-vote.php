<?php
  // error_reporting(E_ALL);
  // ini_set('display_errors', 1);

  session_start();
  error_reporting(E_ALL);
ini_set('display_errors', 1);
  // echo$_SESSION['user_id'];
  // Check if the user is logged in
  if (!isset($_SESSION['user_id'])) {
    ?>
      <script>
        window.location.href = 'login.php';
      </script>
    <?php
      // header("Location: login.php"); // Redirect to the login page if not logged in
      exit();
  }

  // handle verifikasi email
  if(!isset($_SESSION['status_verifikasi']) || empty($_SESSION['status_verifikasi']) || $_SESSION['status_verifikasi'] === 0) {
    echo "
      <script>
        if(confirm('verifikasi email anda')) {
          window.location = 'get-code.php?getcode=".$_SESSION['user_id']."';
        } else {
          window.location = 'home.php';
        }
      </script>
    ";
  }
  
  include('server/koneksi.php');

  $id = $_SESSION['user_id'];

  $result = mysqli_query($conn, "SELECT * FROM users WHERE id = '$id'");
  $data = mysqli_fetch_assoc($result);
  $vote_opportunity = $data['vote_opportunity'];

  // echo $vote_opportunity;
  
  // if(isset($_GET['id_poster'])) {
  //   // $id_poster = $_GET['id_poster'];
  //   // $query = mysqli_query($conn, "SELECT * FROM posters WHERE id_poster = '$id_poster'");
  //   $query = mysqli_query($conn, "SELECT * FROM posters");
  // } else {
    $query = mysqli_query($conn, "SELECT * FROM posters");
  // }

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Vote</title>
    <!-- Swiper JS -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"
    />
    <script defer src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
      /* *,
      *::before,
      *::after {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        list-style-type: none;
      }

      :root {
        --primary: #6a59ff;
        --white: #ffffff;
        --bg: #f5f5f5;
      }

      html {
        font-size: 62.5%;
        scroll-behavior: smooth;
      }

      @media (min-width: 1440px) {
        html {
          zoom: 1.5;
        }
      }

      @media (min-width: 2560px) {
        html {
          zoom: 1.7;
        }
      }

      @media (min-width: 3860px) {
        html {
          zoom: 2.5;
        }
      }

      ::-webkit-scrollbar {
        width: 1.3rem;
      }

      ::-webkit-scrollbar-thumb {
        border-radius: 1rem;
        background: #797979;
        transition: all 0.5s ease-in-out;
      }

      ::-webkit-scrollbar-thumb:hover {
        background: #222224;
      }

      ::-webkit-scrollbar-track {
        background: #f9f9f9;
      } */

      /* .swiper_container {
        height: 100%;
        padding: 2rem 0;
        position: relative;
      } */

      .swiper-slide {
        width: 80%;
        height: 100%;
        /* height: 36rem; */
        position: relative;
      }

      .swiper-slide img {
        width: 100%;
        height: 100%;
        /* height: 36rem; */
        /* border-radius: 2rem; */
        object-fit: cover;
      }

      @media (min-width: 720px) {
        .swiper_container {
          /* height: 52rem; */
          height: 100%;
        }
        .swiper-slide {
          width: 50%;
          /* height: 42rem; */
          height: 100%;
        }
        .swiper-slide img {
          width: 100%;
          /* height: 42rem; */
          height: 100%;
        }
      }

      .myScrollbar::-webkit-scrollbar {
        width: .5rem;
      }

      .myScrollbar::-webkit-scrollbar-thumb {
        border-radius: 1rem;
        background: #fff;
        transition: all 0.5s ease-in-out;
      }

      .myScrollbar::-webkit-scrollbar-thumb:hover {
        background: #222224;
      }

      .myScrollbar::-webkit-scrollbar-track {
        background: rgba(0,0,0, .5);
      }

      .myScrollbar2::-webkit-scrollbar {
        display: none;
      }

      .img-zoom {
        cursor: pointer;
        transition: transform 0.2s ease;
      }
      
      /* Style gambar yang diperbesar (zoom in) */
      .zoom-in {
        transform: scale(2); /* Ubah faktor skalanya sesuai kebutuhan Anda */
      }

      /* .slider-controler .slider-arrow {
        background: var(--white);
        width: 3.5rem;
        height: 3.5rem;
        border-radius: 50%;
        left: 42%;
        transform: translateX(-42%);
        filter: drop-shadow(0px 8px 24px rgba(18, 28, 53, 0.1));
      } */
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

      <form method="post" action="">
        <section class="section-base pt-5 mb-5">
          <!-- Swiper -->
          <div class="swiper swiperku">
            <div class="swiper-wrapper h-auto">

              <?php while($val = mysqli_fetch_assoc($query)) : ?>
                <div class="swiper-slide">
                  <div class="position-relative w-100 h-auto">
                    <div class="swiper-zoom-container h-auto" data-zoom="zoom-image">
                      <div data-sliders="idposter" style="display: none;"><?= $val['id_poster'] ?></div>
                      <div data-sliders="namaPemilik" style="display: none;"><?= $val['nama'] ?></div>
                      <div data-sliders="descPemilik" style="display: none;">
                        <?= $val['desc'] ?>
                      </div>
                      
                      <img src="img/poster-vote/<?= $val['imgposter'] ?>" class="img-zoom" loading="lazy" />
                      <div class="swiper-lazy-preloader swiper-lazy-preloader-white"></div>
                    </div>
                    <button type="button" class="position-absolute p-0" style="bottom: 8px; left: 8px; z-index: 20; border-radius: 8px; border: none; outline:none;" data-zoom="zoom-button">
                      <img src="img/gambar/zoom-icon.svg" alt="icon" style="width: 2em; aspect-ratio: 1;">
                    </button>
                  </div>
                </div>
              <?php endwhile ?>

            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
          </div>

          <p class="text-white mb-0" style="font-size: clamp(12px, 3vw, 14px)">*Anda hanya bisa melakukan vote sebanyak 1x.</p>
        </section>

        <section class="section-base mb-5">
          <div class="row mx-0">
            <div class="col-lg-4 offset-lg-4  col-md-4 col-sm-12 col-12">
              <div class="mb-3">
                <input type="hidden" name="pilihan" value="" id="pilihan" data-sliders="pilihan">
                <button type="submit" name="submit-poster" id="submitPoster" class="bg-white text-xs input-wrapper justify-content-center input-transparent text-decoration-none fw-bold mx-auto py-3 px-4" style="color: #005256; box-shadow: 3px 7px 9px 0px #000000; width: min(80%, 75%);" <?= !isset($vote_opportunity) || empty($vote_opportunity) || $vote_opportunity < 1 ? 'disabled readonly' : ''; ?>>
                  Vote
                </button>
              </div>
            </div>

            <div class="col-lg-4 col-md-4 col-sm-12 col-12">
              <div class="mb-3">
                <button type="button" class="bg-transparent text-xs input-wrapper justify-content-center input-transparent text-decoration-none fw-bold mx-auto py-3 px-4" style="border: 4px solid #fff; background: none; box-shadow: 3px 7px 9px 0px #000000; width: min(80%, 75%);">
                  <a href="browse-poster.php"  class="d-block text-decoration-none text-white" style="background-image: none;">
                    Browse all
                  </a>
                </button>
              </div>
            </div>
          </div>
        </section>

        

        <section class="section-base mb-5">
          <h3 class="text-white text-start fw-semibold" style="font-size: clamp(1em,3vw, 2em);" data-sliders="nama">
            Nama pemilik karya
          </h3>

          <div class="garis"></div>
        </section>

        <section class="section-base mb-5">
          <div class="w-100 overflow-hidden" style="height: clamp(300px,3vh, 500px)">
            <div class="myScrollbar w-100 h-100" style="overflow-y: auto">
              <p class="text-white text-start" style="font-size: clamp(.25em, 3vw, 1.25em);" data-sliders="desc">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloremque tenetur iusto eveniet ab maxime odio quibusdam ea suscipit iste eaque, nihil error. 
                Minima temporibus ut modi cupiditate laudantium officiis vel voluptate accusamus, sed eius quo assumenda eaque ipsa magni distinctio ullam enim voluptatibus, 
                molestiae rerum at labore, quas adipisci beatae consectetur. Est laboriosam officia architecto quibusdam perferendis eligendi cumque iure facilis molestiae quae 
                animi quasi blanditiis maxime ullam sunt provident voluptatibus, corrupti similique placeat quam ea in. Fuga, ullam deserunt voluptates quas reprehenderit aliquid 
                odit nihil dolores assumenda blanditiis cupiditate laborum repellat inventore deleniti ipsa. Non accusamus voluptas veniam nemo similique consequuntur? Ipsa ipsam 
                quod eveniet autem impedit inventore, necessitatibus tempora ratione accusantium pariatur placeat aperiam, blanditiis, sapiente obcaecati possimus voluptatem 
                voluptatum ad perferendis. Commodi ratione totam odit? Fugiat debitis rem totam ipsam architecto at quis nobis? Recusandae similique quod tenetur cupiditate 
                rem, eum, maiores aliquid doloremque rerum delectus possimus quasi corporis facere, impedit autem illo omnis dolorem voluptatibus expedita neque voluptate enim 
                eius ea? Quis doloremque quam nisi, odio vitae aspernatur laudantium adipisci qui dolorem excepturi assumenda animi voluptates facere iure alias consectetur 
                expedita perferendis esse voluptatem! Quis ad in et id ratione officia obcaecati corrupti! Sed, debitis corporis?
              </p>
            </div>
          </div>
        </section>
        
      </form>
    </main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="assets/js/script.js"></script>
    <!-- <script type="module">
      import Swiper from 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.mjs'

      const swiper = new Swiper('.swiperku', {
        effect: "coverflow",
        lazy: true,
        zoom: true,
        grabCursor: true,
        centeredSlides: true,
        loop: true,
        slidesPerView: 'auto',
        coverflowEffect:{
          rotate: 0,
          stretch: 0,
          depth: 100,
          modifier: 2.5,
        },
        // pagination: { el: '.swiper-pagination', clickable: true },
        navigation:{
          nextEl: '.swiper-button-next',
          prevEl: '.swiper-button-prev',
          clickable: true,
        },
      });

      document.addEventListener('DOMContentLoaded', function() {
        const swiperslide = document.querySelectorAll('.swiper-slide')
        const desc = document.querySelector('[data-sliders="desc"]')
        const nama = document.querySelector('[data-sliders="nama"]')
        const checkbox = document.querySelector('[data-sliders="pilihan"]')

        const idposter = document.querySelectorAll('[data-sliders="idposter"]')
        const namaPemilik = document.querySelectorAll('[data-sliders="namaPemilik"]')
        const descPemilik = document.querySelectorAll('[data-sliders="descPemilik"]')
        
        let i = swiperslide.length === 1 ? 0 : 3      
        
        // initialize
        nama.innerHTML = namaPemilik[i].innerHTML;
        desc.innerHTML = descPemilik[i].innerHTML;
        checkbox.value = idposter[i].innerHTML;
        
        swiperslide.forEach(function(slider, idx) {
          
          slider.addEventListener('transitionend', function() {
            const tempname = namaPemilik[idx].innerHTML
            const tempdesc = descPemilik[idx].innerHTML
            const tempid = idposter[idx].innerHTML
            
            checkbox.value = tempid;
            nama.innerHTML = tempname;
            desc.innerHTML = tempdesc;
          })
        })
        i = idx
      })
      </script> -->

      <script type="module">
        import Swiper from 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.mjs';

        const swiper = new Swiper('.swiperku', {
          effect: 'coverflow',
          lazy: true,
          zoom: true,
          grabCursor: true,
          centeredSlides: true,
          loop: false,
          slidesPerView: 'auto',
          coverflowEffect: {
            rotate: 0,
            stretch: 0,
            depth: 100,
            modifier: 2.5,
          },
          navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
            clickable: true,
          },
        });

        const swiperslide = document.querySelectorAll('.swiper-slide');
        const desc = document.querySelector('[data-sliders="desc"]');
        const nama = document.querySelector('[data-sliders="nama"]');
        const checkbox = document.querySelector('[data-sliders="pilihan"]');

        const idposter = document.querySelectorAll('[data-sliders="idposter"]');
        const namaPemilik = document.querySelectorAll('[data-sliders="namaPemilik"]');
        const descPemilik = document.querySelectorAll('[data-sliders="descPemilik"]');

        // deteksi jika ada get method didalam link
        const urlParams = new URLSearchParams(window.location.search);
        const codeUrl = urlParams.get("id_poster");
        if(codeUrl) {
          swiper.activeIndex = codeUrl - 1
        }

        // Function to update image and description based on active index
        function updateSlideContent() {
          return new Promise(function(resolve) {
            const activeIndex = swiper.activeIndex < 1 ? 0 : swiper.activeIndex;
        
            const tempname = namaPemilik[activeIndex].innerHTML;
            const tempdesc = descPemilik[activeIndex].innerHTML;
            const tempid = idposter[activeIndex].innerHTML;
        
            checkbox.value = tempid;
            nama.innerHTML = tempname;
            desc.innerHTML = tempdesc;

            resolve()
          })
        }

        // Initial update
        updateSlideContent();

        // Listen for slide change event
        swiper.on('slideChange', async () => {
          await updateSlideContent();
        });
      </script>
  </body>
</html>

<?php

  if(isset($_POST['submit-poster'])) {
    $id_poster = $_POST['pilihan'];

    // Query the database to retrieve the user with the given email
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id = '$id'");
    $user = mysqli_fetch_assoc($result);
    $user_vote = $user['vote_opportunity'];

    $queryPoster = mysqli_query($conn, "SELECT * FROM posters WHERE id_poster = '$id_poster'");
    $poster = mysqli_fetch_assoc($queryPoster);
    $getTotalPoster = $poster['total_vote'];

    $jumlah_vote = $getTotalPoster + $user_vote;
      
            
    $queryUpdate = mysqli_query($conn, "UPDATE posters SET total_vote = '$jumlah_vote' WHERE id_poster = '$id_poster'");
    $queryUpdateUser = mysqli_query($conn, "UPDATE users SET id_voted = '$id_poster', vote_opportunity = vote_opportunity - 1 WHERE id = '$id'");

    if($queryUpdate) {

      echo "
        <script>
            alert('voting berhasil !');
            window.location.href = 'home.php';
        </script>
      ";
      exit;
    } else {
      echo "
        <script>
            alert('voting gagal !');
            window.location.href = 'e-vote.php';
        </script>
      ";
      exit;
    }

    // Close the database connection
    mysqli_close($conn);
  }

?>

