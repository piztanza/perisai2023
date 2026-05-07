<?php
  session_start();

  // Check if the user is logged in
  if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to the login page if not logged in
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

  $query = mysqli_query($conn, "SELECT * FROM posters");
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>browse all poster</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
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
    </style>
  </head>
  <body>

    <main class="py-3" style="min-height: 100vh;">

      <section class="px-2 text-start">
        <button class="bg-transparent input-transparent input-wrapper h-100 ml-2 mt-2" style="background-image: none; border-radius: 0;" onclick="history.back()">
          <div class="my-icons px-2">
            <img src="img/gambar/back-button.svg" alt="icon-back" class="w-100 h-100">
          </div>
        </button>
      </section>

      <section class="section-base pt-5 mb-5 overflow-hidden" style="padding: 0 clamp(1em, 3vw, 5%); height: calc(100vh - 94px);">
        <div class="myScrollbar w-100 h-100" style="overflow-y: auto;">
          <div class="row mx-0">
            <?php while($val = mysqli_fetch_assoc($query)) : ?>
              <div class="col-lg-3 col-md-3 col-sm-6 col-12">
                <a href="e-vote.php?id_poster=<?= $val['id_poster'] ?>" class="d-block w-100 h-100 py-3 cursor-pointer text-decoration-none">
                  <div class="w-100 h-100 overflow-hidden">
                    <img src="img/poster-vote/<?= $val['imgposter'] ?>" class="w-100 h-100" />
                  </div>
                </a>
              </div>
            <?php endwhile; ?>
          </div>
        </div>

        <p class="text-white mb-0" style="font-size: clamp(12px, 3vw, 14px)">*Anda hanya bisa melakukan vote sebanyak 1x.</p>
      </section>

    </main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

  </body>
</html>