<?php

  session_start();

  // Check if the user is logged in
  if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to the login page if not logged in
    exit();
  }
  
  $id = $_SESSION['user_id'];
  $fullname = $_SESSION['fullname'];
  $email = $_SESSION['email'];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Get Code Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
  </head>
  <body>

    <main class="py-3 d-flex align-items-center justify-content-center" style="min-height: 100vh;">
      <form method="post" action="" class="w-100">
      

      <section class="section-base mb-5">
        <div class="w-100 input-wrapper d-block p-2" style="background: #ffffff90;">
          <div class="w-100 input-wrapper flex-column align-items-center px-2 py-4" style="border: 1px solid #005256; background-image: none;">
            <p class="mb-1 text-center" style="color: #005256; font-size: clamp(1.5em,3vw,3em);">Get Code</p>

            <p class="text-xs text-center mb-5" style="color: #005256; line-height: normal;">
              Silahkan klik tombol dibawah ini untuk mendapatkan kode verifikasi email melalui email anda
            </p>

            <div class="d-flex align-items-center justify-content-center w-100">
              <button type="submit" id="getcode" name="getcode"  class="text-white text-xs input-wrapper justify-content-center input-transparent text-decoration-none fw-bold mx-auto py-3 px-4" style="background: #005256; border: 4px solid #fff; box-shadow: 3px 7px 9px 0px #000000; width: min(40%, 30%);">
                Get Code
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

  if(isset($_POST['getcode'])) {
    
    require_once('server/koneksi.php');

    $code = mt_rand(000000,999999);

    $query = mysqli_query($conn, "UPDATE users SET kode_verifikasi='$code' WHERE id='$id'");

    if($query) {

      try {
        // handle verify email
        $emailSubject2 = 'Registration Successful';
        $emailBody2 = '
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                /* Add CSS styles for the email */
                body {
                    font-family: Arial, sans-serif;
                    padding: 20px;
                    border: 2px solid #ddd;
                    border-radius: 10px;
                }
                h1 {
                    color: #333;
                }
                .verify-email {
                    text-align: center;
                    margin-top: 20px;
                }
                .qr-code img {
                    max-width: 200px;
                }
                .button {
                    border: none;
                    outline: none;
                    box-shadow: 3px 7px 9px 0px #00000050;
                    text-decoration: none;
                    cursor: pointer;
                    padding: 16px 24px;
                    cursor: pointer;
                    background: #005256;
                    color: #fff;
                }
            </style>
        </head>
        <body>
            <h1>Registration Successful</h1>
            <p>Kepada ' . $fullname . ',</p>
            <p>Selamat proses registrasi anda sebagai pengunjung di Road To Perisai 2023 telah berhasil.</p>
            <br />
            <p>Verifikasi Email</p>
            <br />
            <p>Silahkan untuk melakukan verifikasi Email anda terlebih dahulu dengan link dibawah ini</p>
            
            <div class="verify-email">
                <a href="https://perisai2023.id/verification.php?id='.$id.'" class="button">
                    Verifikasi Email
                </a>
            </div>
        </body>
        </html>
        ';

        // ...

        // Send the email
        $emailRecipient = $email; // Replace with the recipient's email address
        $headers = "Content-Type: text/html; charset=UTF-8\r\n";
        
        // Send the email using the mail function (you may need to configure your mail server)
        mail($emailRecipient, $emailSubject2, $emailBody2, $headers);
        // echo 'Message has been sent';
        header("Location: verification.php?id=$id");
        exit;
      } catch (Exception $e) {
          echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
          // header("Location: login.php"); // Redirect to the login page if not logged in
      }
    }
  }
  
?>