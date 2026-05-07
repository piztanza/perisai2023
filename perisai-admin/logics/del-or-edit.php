<?php
  include('../server/connection.php');

  if(isset($_POST['submit-hapus'])) {
    if(!isset($_POST['delete_data'])) {
        echo "
          <script>
            alert('Nothing data to deleted !');
            window.location.href = '../manage-data.php';
          </script>
        ";
        exit;
    }

    foreach($_POST['delete_data'] as $id){

      $sql = "DELETE FROM users WHERE id = '$id'";  
      if(mysqli_query($conn, $sql)) {  
        echo "
          <script>
            alert('delete data successfully !');
            window.location.href = '../manage-data.php';
          </script>
        ";  
      }
    }
  }
  
  if(isset($_POST['submit-edit'])) {

    if(!isset($_POST['edit_name']) ||
      !isset($_POST['edit_phone']) ||
      !isset($_POST['edit_instansi']) ||
      !isset($_POST['edit_status'])) {
        echo "
          <script>
            alert('Nothing data !');
            window.location.href = '../manage-data.php';
          </script>
        ";
        exit;
    }
    // var_dump($_POST['edit_id'][0]);
    foreach($_POST['edit_id'] as $idx => $id){

      // var_dump($_POST["edit_name"][$idx]);
      $name = mysqli_escape_string($conn, $_POST["edit_name"]["$idx"]);
      $phone = mysqli_escape_string($conn, $_POST["edit_phone"]["$idx"]);
      $instansi = mysqli_escape_string($conn, $_POST["edit_instansi"]["$idx"]);
      $status = mysqli_escape_string($conn, $_POST["edit_status"]["$idx"]);

      if($status === "scanned") {
        $statusId = 1;
      } else {
        $statusId = 0;
      }

      $sql = "UPDATE users SET fullname='$name', phone='$phone', instansi='$instansi', status='$status', status_id='$statusId' WHERE id ='$id'";  
      if(mysqli_query($conn, $sql)) {  
        echo "
          <script>
            alert('data update has successfully !');
            window.location.href = '../manage-data.php';
          </script>
        ";  
      }
    }
  }


?>