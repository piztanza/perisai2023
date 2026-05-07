<?php
 session_start();
  
 if(!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
 }

 if(!isset($_GET['edit_id']) || !is_numeric($_GET['edit_id'])) {
   echo "
     <script>
       alert('Nothing user selected to edit !');
       window.location.href = 'manage-data.php';
     </script>
   ";
 }

  include('server/connection.php');
  include('logics/functions.php');

  $editId = mysqli_escape_string($conn, $_GET['edit_id']);

  $query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$editId'");
  $dataAcc = mysqli_fetch_assoc($query);
  
  if(is_null($dataAcc)){
    echo "
     <script>
       alert('mau coba-coba kamu ?!');
       window.location.href = 'manage-data.php';
     </script>
   ";
  }

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/print.css">
  </head>
  <body>

    <main class="print-wrapper" style="background: #005256;">
      <section class="bg-white p-2" style="width: 50%;border-radius: 12px;">
        <form method="post" action="">
          <div class="mb-3">
            <h3 class="text-center">Edit</h3>
          </div>
          <div class="mb-3">
            <div class="w-100 overflow-hidden px-2" style="border: 1px solid #ccc; border-radius: 25px">
              <input type="text" name="created_at" id="created_at" placeholder="dibuat" value="<?= $dataAcc['created_at'] ?>" class="w-100 py-1" style="border: none; outline: none;" disabled readonly>
            </div>
          </div>
          <div class="mb-3">
            <div class="w-100 overflow-hidden px-2" style="border: 1px solid #ccc; border-radius: 25px">
              <input type="text" name="updated_at" id="updated_at" placeholder="diupdate" value="<?= $dataAcc['updated_at'] ?>" class="w-100 py-1" style="border: none; outline: none;" disabled readonly>
            </div>
          </div>
          <div class="mb-3">
            <div class="w-100 overflow-hidden px-2" style="border: 1px solid #ccc; border-radius: 25px">
              <input type="text" name="fullname" id="fullname" placeholder="fullname" value="<?= $dataAcc['fullname'] ?>" class="w-100 py-1" style="border: none; outline: none;">
            </div>
          </div>
          <div class="mb-3">
            <div class="w-100 overflow-hidden px-2" style="border: 1px solid #ccc; border-radius: 25px">
              <input type="text" name="email" id="email" placeholder="email" value="<?= $dataAcc['email'] ?>" class="w-100 py-1" style="border: none; outline: none;">
            </div>
          </div>
          <div class="mb-3">
            <div class="w-100 overflow-hidden px-2" style="border: 1px solid #ccc; border-radius: 25px">
              <input type="phone" name="phone" id="phone" placeholder="phone" value="<?= $dataAcc['phone'] ?>" class="w-100 py-1" style="border: none; outline: none;">
            </div>
          </div>
          <div class="mb-3">
            <div class="w-100 overflow-hidden px-2" style="border: 1px solid #ccc; border-radius: 25px">
              <input type="text" name="instansi" id="instansi" placeholder="instansi" value="<?= $dataAcc['instansi'] ?>" class="w-100 py-1" style="border: none; outline: none;">
            </div>
          </div>
          <div class="mb-3">
            <div class="w-100 overflow-hidden px-2" style="border: 1px solid #ccc; border-radius: 25px">
              <select type="text" name="status" id="status" placeholder="status" class="w-100 py-1" style="border: none; outline: none;">
                <option value="registered" <?php if(strtolower($dataAcc['status']) === 'registered') {echo 'selected="selected"'; } else {echo '';} ?>>registered</option>
                <option value="scanned" <?php if(strtolower($dataAcc['status']) === 'scanned') {echo 'selected="selected"'; } else {echo '';} ?>>scanned</option>
              </select>
            </div>
          </div>
          <div class="mb-3">
            <div class="d-flex justify-content-center">
              <button type="submit" name="submit" class="text-white overflow-hidden py-1 px-2" style="background: #005256; border: none; outline: none; border-radius: 25px;">submit</button>
            </div>
          </div>

        </form>
      </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <!-- <script src="assets/js/script.js"></script> -->
  </body>
</html>

<?php

  if(isset($_POST['submit'])) {
    $name = mysqli_escape_string($conn, $_POST['fullname']);
    $email = mysqli_escape_string($conn, $_POST['email']);
    $phone = mysqli_escape_string($conn, $_POST['phone']);
    $instansi = mysqli_escape_string($conn, $_POST['instansi']);
    $status = mysqli_escape_string($conn, $_POST['status']);

    $status_id = (strtolower($status) === "scanned") ? 1 : 0;

    $updated_at = date('Y-m-d H:i:s');

    $query = "UPDATE users SET updated_at='$updated_at', fullname='$name', email='$email', phone='$phone', instansi='$instansi', status_id='$status_id', status='$status' WHERE id = '$editId'";
    
    if(mysqli_query($conn, $query)) {
      echo "
        <script>
          alert('update user successfully ?!');
          window.location.href = 'manage-data.php';
        </script>
      ";
    } else {
      echo "
        <script>
          alert('update user failed ?!');
          window.location.href = 'manage-data.php';
        </script>
      ";
    }
  }

?>