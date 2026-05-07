<?php
  session_start();

  // Check if the user is logged in
  if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to the login page if not logged in
    exit();
  }

  include('server/koneksi.php');
  $id = $_SESSION['user_id'];
  $query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$id'");
  $user = mysqli_fetch_assoc($query);

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile</title>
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
      
      <section class="mb-3">
        <div class="d-flex ps-2" style="gap: 2em;">
          <button class="bg-transparent input-transparent input-wrapper my-icons ml-2 mt-2" style="background-image: none; border-radius: 0;" data-sidebar="button-sidebar">
            <img src="img/burger-menu.svg" alt="icon-menu" class="w-100 h-100" id="toggleButton2" style="filter: brightness(0) invert(1)">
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

      <form action="" method="post">
        <div class="section-base d-flex justify-content-center align-items-center mb-5">
          <h3 class="text-special text-white" style="font-size: clamp(1em,3vw,4em);">PROFILE</h3>
        </div>
  
        <section class="section-base mb-2">
          <div class="px-2">
            <div class="d-flex flex-row align-items-center justify-content-center mb-2">
              <div class="w-100 overflow-hidden py-2 input-wrapper profile" style="border-radius: 0;">
                <input type="text" id="fullname" name="fullname" placeholder="Nama lengkap" value="<?= $user['fullname']; ?>" class="w-100 bg-transparent input-transparent text-xs" data-input="input-type" disabled readonly>
              </div>
              <button type="button" data-change-type="change" class="bg-transparent input-transparent input-wrapper my-icons ml-2" style="background-image: none; border-radius: 0;">
                <img src="img/edit-profile.svg" alt="button edit" class="p-2 w-100 h-100" style="filter: brightness(0) invert(1)">
              </button>
            </div>
            <div class="d-flex flex-row align-items-center justify-content-center mb-2">
              <div class="w-100 overflow-hidden py-2 input-wrapper profile" style="border-radius: 0;">
                <input type="text" id="instansi" name="instansi" placeholder="Instansi" value="<?= $user['instansi']; ?>" class="w-100 bg-transparent input-transparent text-xs" data-input="input-type" disabled readonly>
              </div>
              <button type="button" data-change-type="change" class="bg-transparent input-transparent input-wrapper my-icons ml-2" style="background-image: none; border-radius: 0;">
                <img src="img/edit-profile.svg" alt="button edit" class="p-2 w-100 h-100" style="filter: brightness(0) invert(1)">
              </button>
            </div>
            <div class="d-flex flex-row align-items-center justify-content-center mb-2">
              <div class="w-100 overflow-hidden py-2 input-wrapper profile" style="border-radius: 0;">
                <input type="text" id="email" name="email" placeholder="Email" value="<?= $user['email']; ?>" class="w-100 bg-transparent input-transparent text-xs" data-input="input-type" disabled readonly>
              </div>
              <button type="button" data-change-type="change" class="bg-transparent input-transparent input-wrapper my-icons ml-2" style="background-image: none; border-radius: 0;" disabled>
                <img src="img/edit-profile.svg" alt="button edit" class="p-2 w-100 h-100" style="filter: brightness(0) invert(1)">
              </button>
            </div>
            <div class="d-flex flex-row align-items-center justify-content-center mb-2">
              <div class="w-100 overflow-hidden py-2 input-wrapper profile" style="border-radius: 0;">
                <input type="text" id="phone" name="phone" placeholder="No. Telepon" value="<?= $user['phone']; ?>" class="w-100 bg-transparent input-transparent text-xs" data-input="input-type" disabled readonly>
              </div>
              <button type="button" data-change-type="change" class="bg-transparent input-transparent input-wrapper my-icons ml-2" style="background-image: none; border-radius: 0;">
                <img src="img/edit-profile.svg" alt="button edit" class="p-2 w-100 h-100" style="filter: brightness(0) invert(1)">
              </button>
            </div>
  
            <div class="mb-3 pt-5">
              <button type="submit" id="edit" name="edit"  class="bg-transparent text-white text-xs input-wrapper justify-content-center input-transparent text-decoration-none fw-bold mx-auto py-3 px-4" style="border: 4px solid #fff; background: none; box-shadow: 3px 7px 9px 0px #000000; width: min(40%, 50%);">
                Edit profile 
              </button>
            </div>
          </div>
        </section>
      </form>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="assets/js/script.js"></script>
    <script>
      const btns = document.querySelectorAll('[data-change-type="change"]');
      const inputs = document.querySelectorAll('[data-input="input-type"]');

      btns.forEach(function(value, index) {
        value.addEventListener('click',function() {
          if(inputs[index].hasAttribute('disabled') && inputs[index].hasAttribute('readonly')) {
            inputs[index].removeAttribute('disabled');
            inputs[index].removeAttribute('readonly');
            inputs[index].classList.remove('bg-transparent');
            inputs[index].style.color="#005256";
          } else {
            inputs[index].setAttribute('disabled', 'disabled');
            inputs[index].setAttribute('readonly', 'readonly');
            inputs[index].classList.add('bg-transparent');
            inputs[index].style.color="#ffffff";
          }
        });
      });
    </script>
  </body>
</html>

<?php

  if(isset($_POST['edit'])) {

    $fullname = isset($_POST['fullname']) ? mysqli_escape_string($conn, $_POST['fullname']) : $_SESSION['fullname'];
    $instansi = isset($_POST['instansi']) ? mysqli_escape_string($conn, $_POST['instansi']) : $_SESSION['instansi'];
    // $email = isset($_POST['email']) ? mysqli_escape_string($conn, $_POST['email']) : $_SESSION['email'];
    $phone = isset($_POST['phone']) ? mysqli_escape_string($conn, $_POST['phone']) : $_SESSION['phone'];

    $queryCheck = mysqli_query($conn, "SELECT * FROM users WHERE id = '$id'");
    $checkData = mysqli_fetch_assoc($queryCheck);

    // $checkEmail = $checkData['email'];

    // $status_verifikasi = $email === $checkEmail ? $_SESSION['status_verifikasi'] : 0;
    $date = date("Y-m-d H:i:s");

    $queryUpdate = mysqli_query($conn, "UPDATE users SET updated_at = '$date', fullname = '$fullname', phone = '$phone', instansi = '$instansi' WHERE id = '$id'");

    if($queryUpdate) {
      session_unset();
      session_destroy();

      echo "
        <script>
          alert('Data has updated');
          window.location = 'home.php';
        </script>
      ";
    }
  }
?>