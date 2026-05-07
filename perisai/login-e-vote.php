<?php
  

?>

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

    <form class="" action="" method="post" class="position-relative">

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
    
      </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  </body>
</html>

<?php

  // // Check if the form is submitted
  // if (isset($_POST['login'])) {
  //   // Include your database connection code here
  //   // Replace 'DB_HOST', 'DB_USER', 'DB_PASSWORD', and 'DB_NAME' with your actual database credentials
  //   include("server/koneksi.php");

  //   // Check if the connection was successful
  //   if (!$conn) {
  //       die("Database connection failed: " . mysqli_connect_error());
  //   }

  //   // Get user input from the form
  //   $email = mysqli_real_escape_string($conn, $_POST['email']);
  //   $idposter = mysqli_real_escape_string($conn, $_POST['idposter']);
  //   // $password = $_POST['password'];

  //   // Query the database to retrieve the user with the given email
  //   $sql = "SELECT * FROM users WHERE email='$email'";
  //   $result = mysqli_query($conn, $sql);

  //   $queryPoster = mysqli_query($conn, "SELECT * FROM posters WHERE id_poster = '$idposter'");
  //   $poster = mysqli_fetch_assoc($queryPoster);
  //   $getTotalPoster = $poster['total_vote'];

  //     if (mysqli_num_rows($result) > 0) {
  //       $user = mysqli_fetch_assoc($result);

  //       if ($user) {

  //         $id_user = $user['id'];
  //         $user_vote = $user['vote_opportunity'];

  //         $jumlah_vote = $getTotalPoster + $user_vote;

  //         // echo $jumlah_vote;
            
  //         $queryUpdate = mysqli_query($conn, "UPDATE posters SET total_vote = '$jumlah_vote' WHERE id_poster = '$idposter'");

  //         if($queryUpdate) {
  //           $queryUpdateUser = mysqli_query($conn, "UPDATE users SET id_voted = '$idposter', vote_opportunity = 0 WHERE id = '$id_user'");

  //           echo "
  //             <script>
  //                 alert('voting berhasil !');
  //                 window.location.href = 'index.php';
  //             </script>
  //           ";
  //           exit;
  //         }
          
  //       } else {
  //         // Invalid credentials; display an error message
  //         echo "
  //             <script>
  //                 alert('Invalid Email !');
  //                 window.location.href = '../index.php';
  //             </script>
  //         ";
  //         exit;
  //       }
  //   } else {
  //       echo "
  //           <script>
  //               alert('Email doesn\'t exist !');
  //               window.location.href = '../index.php';
  //           </script>
  //       ";
  //       exit;
  //   }

  //   // Close the database connection
  //   mysqli_close($conn);
  // }
  // Check if the form is submitted
  session_start();
  if (isset($_POST['login'])) {
    error_reporting(E_ALL);
ini_set('display_errors', 1);
    // Include your database connection code here
    // Replace 'DB_HOST', 'DB_USER', 'DB_PASSWORD', and 'DB_NAME' with your actual database credentials
    include("server/koneksi.php");

    // Check if the connection was successful
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    // Get user input from the form
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    // $idposter = mysqli_real_escape_string($conn, $_POST['idposter']);
    // $password = $_POST['password'];

    // Query the database to retrieve the user with the given email
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

      if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if ($user) {

          $_SESSION['user_id'] = $user['id'];
          $_SESSION['fullname'] = $user['fullname'];
          $_SESSION['instansi'] = $user['instansi'];
          $_SESSION['email'] = $user['email'];
          $_SESSION['phone'] = $user['phone'];
          $_SESSION['status_verifikasi'] = $user['status_verifikasi'];

          echo "
            <script>
                window.location.href = '/e-vote.php';
            </script>
          ";
          exit();
        } else {
          echo "
              <script>
                  alert('Email doesn\'t exist !');
                  window.location.href = '../index.php';
              </script>
          ";
          exit();
        }
      }

    // Close the database connection
    mysqli_close($conn);
  }

?>