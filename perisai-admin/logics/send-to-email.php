<?php
  include('../server/connection.php');
  include('functions.php');

  include(dirname(__DIR__) . '/vendor/autoload.php'); // Sesuaikan dengan path ke autoload.php
  set_time_limit(60);

  use PHPMailer\PHPMailer\PHPMailer;
  use PHPMailer\PHPMailer\SMTP;
  use PHPMailer\PHPMailer\Exception;

  if(isset($_POST['submit-send'])) {
    // handle jika tidak ada sertifikat atau dokumen yang di impor
    // if((empty($_FILES['import-certificate']["size"]) || $_FILES['import-certificate']["error"] == 4)  &&
    //   (empty($_FILES['import-document']["size"]) || $_FILES['import-document']["error"] == 4)) {
    //   echo "
    //     <script>
    //       alert('Nothing certificate or document to send !');
    //       window.location.href = '../send.php';
    //     </script>
    //   ";
    //   exit();
    // }

    // handle jika tidak ada menu yang dipilih
    if(empty($_POST['choose-selected']) && empty($_POST['choose-name'])) {
      echo "
        <script>
          alert('No one menu selected !');
          window.location.href = '../send.php';
        </script>
      ";
      exit();
    }

    // handle menu radio button
    if (isset($_POST['choose-selected'])) {
      $mail = new PHPMailer(true);

      $select = $_POST['choose-selected'];
      $getdata = getData("SELECT * FROM users WHERE status = '$select'");
      
      $handleError = [];

      try {
        // Konfigurasi SMTP
        $mail->isSMTP();
        $mail->Host = 'perisai2023.id'; // Ganti dengan server SMTP Anda
        $mail->SMTPAuth = true;
        $mail->Username = 'certificate@perisai2023.id'; // Ganti dengan username SMTP Anda
        $mail->Password = 'Perisai2023'; // Ganti dengan password SMTP Anda
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('certificate@perisai2023.id', 'PERISAI 2023'); // Ganti dengan alamat email dan nama Anda
        
        // Loop melalui hasil query
        foreach ($getdata as $result => $key) {

          try {
            // Alamat email penerima
            $to = $key['email'];
            $iduser = $key['id'];
            $name = $key['fullname'];

            $username = explode("@", $to);
            $username = $username[0]."_".$iduser;

            $mail->isHTML();
            
            $mail->addAddress($to, $name); // Ganti dengan alamat email penerima

            $filePath = str_replace("\\", "/",dirname(__DIR__, 1)) . "/certificate/$username.jpg";
            $mail->addAttachment($filePath);

            // // Lampiran file PDF
            // if(!empty($_FILES['import-certificate']['size'])) {
            //   $filePath = $_FILES['import-certificate']['tmp_name'];
            //   $mail->addAttachment($filePath);
            // }

            // if(!empty($_FILES['import-document']['size'])) {
            //   $filePath = $_FILES['import-document']['tmp_name'];
            //   $mail->addAttachment($filePath);
            // }

            // Subjek email
            $mail->Subject = 'CERTIFICATE OR DOCUMENT BY PERISAI 2023';

            // Isi pesan email (Opsional)
            $mail->Body = "
            <html>
              <head>
                <title>Pengiriman Sertifikat dan Dokumen</title>
              </head>
              <body>
                <p>Kpd Yth. Bapak/Ibu " . $name . "</p>
                <p>
                  Terimakasih atas partisipasi Anda dalam mensukseskan kegiatan PERISAI 2023.
                  <br>
                  Sebagai tanda apresiasi dari BPDPKS, kami sampaikan sertifikat untuk Anda
                  <br>
                  dalam dokumen terlampir.
                  <br>
                  Terimakasih
                </p>
                <p>Salam,</p>
                <p>Panitia BPDPKS</p>
              </body>
            </html>
            ";

            // Kirim email
            $mail->send();

            $updateStatusDelivery = mysqli_query($conn, "UPDATE users SET status_delivery = 1 WHERE id = '$iduser'");

            if(!$updateStatusDelivery) {
              $handleError[] = "status gagal diubah ke: $to. Kesalahan: {$mail->ErrorInfo}<br>";
            }

          } catch (Exception $e) {
            $handleError[] = "Email gagal terkirim ke: $to. Kesalahan: {$mail->ErrorInfo}<br>";
          } finally {
            // Reset pengaturan email untuk penerima berikutnya
            $mail->clearAddresses();
            $mail->clearAttachments();
          }
        }

        if(!empty($handleError)) {
          $err = implode(",", $handleError);
          $totalErr = count($handleError);
          echo "
            <script>
              alert('Email failed to sent : $totalErr, which is : $err');
              window.location.href = '../send.php';
            </script>
          ";
        } else {
          echo "
            <script>
              alert('Certificate or document has sent to Email');
              window.location.href = '../send.php';
            </script>
          ";
        }
      } catch (Exception $e) {
        echo "
          <script>
            alert('Kesalahan saat konfigurasi SMTP: {$e->getMessage()}');
            window.location.href = '../send.php';
          </script>
        ";
      }
      
    }


    // handle menu checkbox
    if (isset($_POST['choose-name'])) {
      // handle jika tidak ada user yang dipilih dari table
      if(!isset($_POST['choose_send'])) {
        echo "
          <script>
            alert('No one user selected !');
            window.location.href = '../send.php';
          </script>
        ";
        exit();
      }

      $databyid = $_POST['choose_send'];

      $handleError = [];

      $mail = new PHPMailer(true);

      try {
        // Konfigurasi SMTP
        $mail->isSMTP();
        $mail->Host = 'perisai2023.id'; // Ganti dengan server SMTP Anda
        $mail->SMTPAuth = true;
        $mail->Username = 'certificate@perisai2023.id'; // Ganti dengan username SMTP Anda
        $mail->Password = 'Perisai2023'; // Ganti dengan password SMTP Anda
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('certificate@perisai2023.id', 'PERISAI 2023'); // Ganti dengan alamat email dan nama Anda
        
        // Loop melalui hasil query
        foreach ($databyid as $key => $value) {
          // konfigurasi pengiriman email
          $getEmailByIdquery = mysqli_query($conn, "SELECT * FROM users WHERE id ='$value'");
          $getEmailById = mysqli_fetch_assoc($getEmailByIdquery);

          try {
            // Alamat email penerima
            $to = $getEmailById['email'];
            $name = $getEmailById['fullname'];
            $iduser = $getEmailById['id'];

            $username = explode("@", $to);
            $username = $username[0]."_".$iduser;

            $mail->isHTML();

            $filePath = str_replace("\\", "/",dirname(__DIR__, 1)) . "/certificate/$username.jpg";
            $mail->addAttachment($filePath);
            
            $mail->addAddress($to, $name); // Ganti dengan alamat email penerima

            // Lampiran file PDF
            // if(!empty($_FILES['import-certificate']['size'])) {
            //   $filePath = $_FILES['import-certificate']['tmp_name'];
            //   $mail->addAttachment($filePath);
            // }

            // if(!empty($_FILES['import-document']['size'])) {
            //   $filePath = $_FILES['import-document']['tmp_name'];
            //   $mail->addAttachment($filePath);
            // }
            
            // Subjek email
            $mail->Subject = 'CERTIFICATE OR DOCUMENT BY PERISAI 2023';

            // Isi pesan email (Opsional)
            $mail->Body = "
            <html>
              <head>
                <title>Pengiriman Sertifikat dan Dokumen</title>
              </head>
              <body>
                <p>Kpd Yth. Bapak/Ibu " . $name . "</p>
                <p>
                  Terimakasih atas partisipasi Anda dalam mensukseskan kegiatan PERISAI 2023.
                  <br>
                  Sebagai tanda apresiasi dari BPDPKS, kami sampaikan sertifikat untuk Anda
                  <br>
                  dalam dokumen terlampir.
                  <br>
                  Terimakasih
                </p>
                <p>Salam,</p>
                <p>Panitia BPDPKS</p>
              </body>
            </html>
            ";

            // Kirim email
            $mail->send();
            
            $updateStatusDelivery = mysqli_query($conn, "UPDATE users SET status_delivery = 1 WHERE id = '$iduser'");

            if(!$updateStatusDelivery) {
              $handleError[] = "status gagal diubah ke: $to. Kesalahan: {$mail->ErrorInfo}<br>";
            }

          } catch (Exception $e) {
            $handleError[] = "Email gagal terkirim ke: $to. Kesalahan: {$mail->ErrorInfo}<br>";
          } finally {
            // Reset pengaturan email untuk penerima berikutnya
            $mail->clearAddresses();
            $mail->clearAttachments();
          }
        }

        if(!empty($handleError)) {
          $err = implode(",", $handleError);
          $totalErr = count($handleError);
          echo "
            <script>
              alert('Email failed to sent : $totalErr, which is : $err');
              window.location.href = '../send.php';
            </script>
          ";
        } else {
          echo "
            <script>
              alert('Certificate or document has sent to Email');
              window.location.href = '../send.php';
            </script>
          ";
        }
      } catch (Exception $e) {
        echo "
          <script>
            alert('Kesalahan saat konfigurasi SMTP: {$e->getMessage()}');
            window.location.href = '../send.php';
          </script>
        ";
      }

    }
  }

?>