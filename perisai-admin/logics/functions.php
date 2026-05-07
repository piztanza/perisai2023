<?php
  include(dirname(__DIR__) . '/server/connection.php');

  // count data
  function getCount($query) {
    global $conn;

    $get_data = mysqli_query($conn, $query);
    $count = mysqli_num_rows($get_data);
    
    return $count;
  }

  // get data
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