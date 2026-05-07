<?php
  include('server/koneksi.php');

  $query = mysqli_query($conn, "SELECT * FROM posters");

?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Vote Touch Screen</title>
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

      .swiper_container {
        height: 100%;
        padding: 2rem 0;
        position: relative;
      }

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
      .padding-me {
        padding: 0 8%;
      }

      .swiper-slide-next {
        transform: translate3d(0px, 0px, -249.813px) rotateX(0deg) rotateY(0deg) scale(0.8)!important;
      }

      .swiper-slide-prev {
        transform: translate3d(0px, 0px, -250px) rotateX(0deg) rotateY(0deg) scale(0.8)!important;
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
        .padding-me {
          padding: 0 15%;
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
      <form method="post" action="">
        <section class="section-base pt-5 mb-5">

          <h3 id="faq" class="text-special fw-bold text-center mb-4" style="font-family: 'montserrat';">
            List Of Contents
          </h3>

          <p class="mb-4 text-start text-xs" style="line-height: normal;">
            Silahkan klik tombol " <img src="img/gambar/playbutton.svg" alt="button play" style="filter: brightness(0) invert(1); width: 20px "> " untuk menuju poster.
          </p>
          
          <div class="overflow-hidden w-100 mb-5" style="height: 500px;">
            <div class="myScrollbar h-100" style="overflow-y: auto">
              <div class="text-start mb-4">
                <?php $i = 0; ?>
                <?php while($val = mysqli_fetch_assoc($query)) : ?>
                  <div class="d-flex align-items-center p-2">
                    <div class="w-100">
                      <p class="mb-0 text-white fw-semibold" style="line-height: normal; color: #6C8F25!important;">
                        <?= $val['nama'] ?>
                      </p>
                      <p class="mb-0 text-white" style="line-height: normal;">
                        <?= $val['desc'] ?>
                      </p>
                    </div>
                    <a href="#swiperku" data-slide-to="<?= $i ?>" class="slide-button text-decoration-none text-white">
                      <div class="d-flex justify-content-end">
                        <div class="my-icons btn-shadow bg-transparent p-2" style="box-shadow: none;">
                          <img src="img/gambar/playbutton.svg" alt="button play" id="<?=$i?>" class="w-100 h-100" style="filter: brightness(0) invert(1)">
                        </div>
                      </div>
                    </a>
                  </div>
                <?php $i++; ?>
                <?php endwhile ?>
              </div>
            </div>
          </div>
        </section>

        <section class="padding-me">
          <!-- Swiper -->
          <div class="swiper swiperku -mx-5" id="swiperku">
            <div class="swiper-wrapper h-auto">
              <?php mysqli_data_seek($query, 0); // Mengatur pointer data kembali ke awal ?>
              <?php $i = 0; ?>
              <?php while($val = mysqli_fetch_assoc($query)) : ?>
                <div class="swiper-slide">
                  <div class="position-relative w-100 h-auto">
                  <div class="swiper-zoom-container h-auto" data-zoom="zoom-image">
                    <div data-sliders="namaPemilik" style="display: none;"><?= $val['nama'] ?></div>
                    <div data-sliders="qrcodeImg" style="display: none;">qr_codes/poster/<?= $val['imgqrcode'] ?></div>
                    
                    <img src="img/poster-vote/<?= $val['imgposter'] ?>" class="img-zoom" loading="lazy" data-bs-toggle="modal" data-bs-target="#staticBackdrop" />
                    <!-- <img src="img/poster-vote/<?= $val['imgposter'] ?>" class="img-zoom" loading="lazy" /> -->
                    <div class="swiper-lazy-preloader swiper-lazy-preloader-white"></div>
                  </div>

                    <!-- <button type="button" class="position-absolute p-0" style="bottom: 8px; left: 8px; z-index: 20; border-radius: 8px; border: none; outline:none;" data-zoom="zoom-button">
                      <img src="img/gambar/zoom-icon.svg" alt="icon" style="width: 2em; aspect-ratio: 1;">
                    </button> -->
                  </div>
                </div>
                <?php $i++; ?>
              <?php endwhile ?>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
          </div>

          <p class="text-white mb-0" style="font-size: clamp(12px, 3vw, 14px)">*Anda hanya bisa melakukan vote sebanyak 1x.</p>
        </section>

        <section class="padding-me mb-5">
          <h3 class="text-white text-center fw-semibold" style="font-size: clamp(1em,3vw, 2em);" data-sliders="nama">
            Nama pemilik karya
          </h3>

          <div class="garis"></div>
        </section>

        <section class="padding-me mb-5">
          <p class="text-white mb-3" style="font-size: clamp(32px, 2vw, 24px);">
            <!-- *Scan QR-Code berikut untuk melihat informasi mengenai karya
            <br>
            dan melakukan “Vote” pada Poster yang ditampilkan pada layar ini. -->
            Scan to Vote
          </p>

          <div class="col-lg-5 col-md-4 col-sm-10 col-8" style="aspect-ratio: 1;">
            <img src="qr_codes/_qrcode.png" alt="qr-code" class="w-100 h-100" data-sliders="qrcode">
          </div>
        </section>
        
      </form>

        <!-- Modal -->
        <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl overflow-hidden" style="margin: 0px; padding: 0px; --bs-modal-width: 1600px;">
            <div class="modal-content">
              <!-- <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Schedule Day 1</h1>
                <button type="button" data-bs-dismiss="modal" ></button>
              </div> -->
              <div class="modal-body" style="padding: 0px; margin: 0px; background-image: url('img/bg-pc.jpg');">
                <div class="w-100 overflow-hidden">
                  <img src="img/gambar/cover-katalog-new22.svg" alt="gambar" class="w-100" style="height: 100vh;">
                  
                  <!-- <img src="img/gambar/arrow-down.gif" alt="gambar" class="w-100" style="width: 20px"> -->
                </div>
              </div>
            </div>
          </div>
        </div>


        <!-- Modal -->
        <div class="modal fade" id="staticBackdrop" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl modal-dialog-scrollable overflow-hidden">
            <div class="modal-content">
              <div class="modal-header">
                <!-- <h1 class="modal-title fs-5" id="staticBackdropLabel"></h1> -->
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="w-100 overflow-hidden">
                  <img src="img/poster-vote/" alt="gambar" class="w-100" data-sliders="modal-slider">
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal -->
        <!-- <div class="modal fade" id="staticBackdrop" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl overflow-hidden" style="margin: 0px; padding: 0px;">
            <div class="modal-content">
              
              <div class="modal-body" style="padding: 0px; margin: 0px; background-image: url('img/bg-pc.jpg');">
                <div class="section-base">
                  <div class="w-100 overflow-hidden">
                    <img src="img/poster-vote/" alt="gambar" class="w-100" data-sliders="modal-slider">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div> -->
    </main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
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

      const swiperslide = document.querySelectorAll('.swiper-slide')
      const qrcode = document.querySelector('[data-sliders="qrcode"]')
      const nama = document.querySelector('[data-sliders="nama"]')
      const namaPemilik = document.querySelectorAll('[data-sliders="namaPemilik"]')
      const qrcodeImg = document.querySelectorAll('[data-sliders="qrcodeImg"]')
      
      let i = 3
      let tempname = namaPemilik[i].innerHTML
      let tempqrcode = qrcodeImg[i].innerHTML
      
      
      // initialize
      nama.innerHTML = tempname
      qrcode.src = tempqrcode
      
      swiperslide.forEach(function(slider, idx) {
        
        slider.addEventListener('transitionend', function() {
          tempname = namaPemilik[idx].innerHTML
          tempqrcode = qrcodeImg[idx].innerHTML
          
          nama.innerHTML = tempname
          qrcode.src = tempqrcode
          
        })
        i = idx
      })
    </script> -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <script type="text/javascript">

      $(window).on('load', function() {
          $('#myModal').modal('show');
      }); 

      $(document).ready(function(){

        let idleTimer;

        function resetIdleTimer() {
          clearTimeout(idleTimer);
          idleTimer = setTimeout(showPopup, 180000); // 180000 ms = 3 menit
        }

        function showPopup() {
          $('#myModal').modal('show');
        }

        function hidePopup() {
          $('#myModal').modal('hide');
          resetIdleTimer();
        }

        window.addEventListener('mousemove', hidePopup);
        window.addEventListener('keydown', hidePopup);

        $('#myModal').on('click', function(e) {  
          $('#myModal').modal('hide');
        });
        $('#staticBackdrop').on('click', function(e) {  
          $(this).modal('hide');
        });
      });
    </script>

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

        const swiperslide = document.querySelectorAll('.swiper-slide')
        const qrcode = document.querySelector('[data-sliders="qrcode"]')
        const nama = document.querySelector('[data-sliders="nama"]')
        const modalSlider = document.querySelector('[data-sliders="modal-slider"]')

        const namaPemilik = document.querySelectorAll('[data-sliders="namaPemilik"]')
        const qrcodeImg = document.querySelectorAll('[data-sliders="qrcodeImg"]')
        
        const buttonPlay = document.querySelectorAll('#playButton')
        const img = document.querySelectorAll('.img-zoom')

        // Function to update image and description based on active index
        function updateSlideContent() {
          return new Promise(function(resolve) {
            const activeIndex = swiper.activeIndex < 1 ? 0 : swiper.activeIndex;
        
            const tempname = namaPemilik[activeIndex].innerHTML;
            const tempqrcode = qrcodeImg[activeIndex].innerHTML;
            const imgsrc = img[activeIndex].src;

            nama.innerHTML = tempname;
            qrcode.src = tempqrcode;
            buttonPlay.src = "img/gambar/playbuttonBlue.svg";
            modalSlider.src = imgsrc;

            resolve()
          })
        }

        // Initial update
        updateSlideContent();

        // Listen for slide change event
        swiper.on('slideChange', async () => {
          await updateSlideContent();
        });

        // Add click event listeners to anchor tags
        const slideButtons = document.querySelectorAll('.slide-button');

        slideButtons.forEach(button => {
          button.addEventListener('click', (e) => {
            e.preventDefault(); // Prevent the default anchor tag behavior

            const targetId = button.getAttribute("href");
            document.querySelector(targetId).scrollIntoView({ behavior: "smooth", });
            // const targetElement = document.querySelector(targetId);

            // if (targetElement) { 
            //   targetElement.scrollIntoView({ behavior: "smooth", });
            // }

              
            const slideIndex = parseInt(button.getAttribute('data-slide-to'));
            swiper.slideTo(slideIndex); // Slide to the specified index
          });
        });
      </script>
  </body>
</html>