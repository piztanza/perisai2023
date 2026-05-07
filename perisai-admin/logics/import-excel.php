<!-- handle import data -->
<?php

  if(isset($_POST['import_submit'])) {
    include('../server/connection.php');
  
      // get user input
      $fileName = $_FILES["import_file"]["name"];

      // get the last word in string from file name to get the extension
      $fileExt = explode(".", $fileName);
      $fileExt = strtolower(end($fileExt));

      // create a new name for file who has uploaded.
      $newFileName = date("Y.m.d") . " - " . date("H.i.s") . "." . $fileExt;

      // set the target directory to push a new file
      $targetDir = "../uploads/" . $newFileName;

      // push a new file into target directory
      move_uploaded_file($_FILES["import_file"]["tmp_name"], $targetDir);

      error_reporting(0);
      ini_set("display_errors", 0);

      require "../package/excel_reader2.php";
      require "../package/SpreadsheetReader.php";

      $reader = new SpreadsheetReader($targetDir);
      
      foreach($reader as $key => $value) {
        $name = $value[0];
        $phone = $value[1];
        $instansi = $value[2];
        $status = $value[3];

        mysqli_query($conn, "INSERT INTO users (fullname, phone, instansi, status) VALUES ('$name', '$phone', '$instansi', '$status')");
      }

      echo "
      <script>
        alert('Successfully Imported');
        document.location.href = '../manage-data.php';
      </script>
      ";
  
    }
  ?>