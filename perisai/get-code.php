<?php

  if(!isset($_GET['getcode']) || empty($_GET['getcode'])) {
    echo "
      <script>
        alert('Redirect Error !');
        window.location = 'home.php';
      </script>
    ";
    exit;
  }

  require_once('server/koneksi.php');

  $id = mysqli_escape_string($conn, $_GET['getcode']);
  $code = str_pad(mt_rand(000000,999999), 6, '0', STR_PAD_LEFT);

  $query = mysqli_query($conn, "UPDATE users SET kode_verifikasi='$code' WHERE id='$id'");

  if($query) {

    $query_getData = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
    $data = mysqli_fetch_assoc($query_getData);

    $fullname = $data['fullname'];
    $email = $data['email'];
    
    try {
      // handle verify email
      $emailSubject2 = 'Get Code Verification Email';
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
              text-align: left;
              margin-top: 20px;
            }
            .qr-code img {
              max-width: 200px;
            }
          </style>
        </head>
        <body>
          <h1>Kode Verifikasi Email</h1>
          <p>Kepada ' . $fullname . ',</p>
          <br />
          <p>Kode Verifikasi Email Anda adalah : <b>'.$code.'</b></p>
          <br />
          <p>Silahkan untuk melakukan verifikasi Email anda terlebih dahulu dengan link dibawah ini</p>
          
          <div class="verify-email">
            <a href="https://perisai2023.id/auto-verification.php?id='.$id.'" style="background-color: #005256; color: #fff; text-decoration: none; padding: 16px 24px; border: none; outline: none; box-shadow: 3px 7px 9px 0px #00000050; cursor: pointer;">
              Verifikasi Email
            </a>
          </div>
        </body>
      </html>
      ';

      // Send the email
      $emailRecipient = $email; // Replace with the recipient's email address
      $headers = "Content-Type: text/html; charset=UTF-8\r\n";
      
      // Send the email using the mail function (you may need to configure your mail server)
      mail($emailRecipient, $emailSubject2, $emailBody2, $headers);

      echo "
      <script>
        window.location = 'verification.php?id=$id';
      </script>
      ";
      // header("Location: verification.php?id=$id");
      exit;
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        // header("Location: login.php"); // Redirect to the login page if not logged in
    }
  }

?>