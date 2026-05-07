<?php 
  include("connection.php");

  function getData($query) {
    global $conn;

    $datas = [];
    $sql = mysqli_query($conn, $query);

    while($data = mysqli_fetch_assoc($sql)) {
      $datas[] = $data;
    }

    return $datas;
  }
?>