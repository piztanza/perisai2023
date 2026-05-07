<?php

  // Check if the user is logged in
  if (!isset($_GET['id'])) {
    header("Location: https://google.com"); // Redirect to the login page if not logged in
    exit();
  }
  
  include('server/koneksi.php');


  $id = mysqli_escape_string($conn, $_GET['id']);

  $queryGetData = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");

  // Check if the user is available
  if (mysqli_num_rows($queryGetData) < 1) {
    header("Location: https://google.com"); // Redirect to the login page if not logged in
    exit();
  }

  $getUserData = mysqli_fetch_assoc($queryGetData);
  
  $kode_verifikasi = $getUserData['kode_verifikasi'];


?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Code Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
      input::placeholder {
        color: #005256;
      }
    </style>
  </head>
  <body>

    <main class="py-3 d-flex align-items-center justify-content-center" style="min-height: 100vh;">
      <form method="post" action="" class="w-100">
      

      <section class="section-base mb-5">
        <div class="w-100 input-wrapper d-block p-2" style="background: #ffffff90;">
          <div class="w-100 input-wrapper flex-column align-items-center px-2 py-4" style="border: 1px solid #005256; background-image: none;">
            <p class="mb-1 text-center" style="color: #005256; font-size: clamp(1.5em,3vw,3em);">Verification Code</p>

            <p class="text-xs text-center mb-5" style="color: #005256; line-height: normal;">
              Gunakan kode yang telah dikirim ke email Anda
            </p>

            <div class="col-lg-10 col-md-10 col-sm-10 col-10">
              <div class="w-100 overflow-hidden py-2 input-wrapper mb-3" style="border-radius: 30px;">
                <input type="text" minlength="6" pattern="[0-9]{6}" id="code" name="code" placeholder="Verification Code" class="px-3 w-100 bg-transparent input-transparent text-xs" style="color: #005256;">
              </div>
            </div>

            <div class="d-flex align-items-center justify-content-center w-100">
              <button type="submit" id="submit-verification" name="submit-verification"  class="text-white text-xs input-wrapper justify-content-center input-transparent text-decoration-none fw-bold mx-auto py-3 px-4" style="background: #005256; border: 4px solid #fff; box-shadow: 3px 7px 9px 0px #000000; width: min(40%, 30%);">
                Verification
              </button>
            </div>

          </div>
        </div>
      </section>
        
      </form>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  </body>
</html>

<?php

  if(isset($_POST['submit-verification'])) {
  

    $inputCode = mysqli_escape_string($conn, $_POST['code']);
    
    if($inputCode !== $kode_verifikasi || empty($inputCode)) {
      echo "
        <script>
          alert('Kode yang anda masukkan salah !');
        </script>
      ";
      exit;
    }

    $query = mysqli_query($conn, "UPDATE users SET kode_verifikasi='', status_verifikasi= 1 WHERE id='$id'");

    if($query) {
      
      session_start();
      session_unset();
      session_destroy();

      echo "
        <script>
          alert('Email Anda berhasi di verifikasi !');
          window.location = 'login.php'
        </script>
      ";
    }
  }
  
?>