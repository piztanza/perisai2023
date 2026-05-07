<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/print.css">
  </head>
  <body>

    <main class="print-wrapper" style="background: #005256;">
      <section class="bg-white p-2" style="max-width: 500px;border-radius: 12px;">
        <form method="post" action="">
          <div class="mb-3">
            <h3 class="text-center">Login Panel</h3>
          </div>
          <div class="mb-3">
            <div class="w-100 overflow-hidden px-2" style="border: 1px solid #ccc; border-radius: 25px">
              <input type="text" name="username" id="username" placeholder="username" class="w-100 py-1" style="border: none; outline: none;">
            </div>
          </div>
          <div class="mb-3">
            <div class="w-100 overflow-hidden px-2" style="border: 1px solid #ccc; border-radius: 25px">
              <input type="password" name="password" id="password" placeholder="password" class="w-100 py-1" style="border: none; outline: none;">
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
  session_start();
  include('server/connection.php');

  if(isset($_POST['submit'])) {
    $username = mysqli_escape_string($conn, $_POST['username']);
    $password = mysqli_escape_string($conn, $_POST['password']);
    
    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username' AND password = '$password'");

    if($query) {
      $account = mysqli_fetch_assoc($query);

      if($account) {
        $_SESSION['user_id'] = $account['id'];
        $_SESSION['name'] = $account['name'];
        header("Location: index.php"); // Redirect to a dashboard or protected page
      } else {
        // Invalid credentials; display an error message
        echo "Invalid email.";
      }
    } else {
      // Error in database query
      echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    mysqli_close($conn);
  }
?>