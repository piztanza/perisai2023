<?php
  include('functions.php');
  // Fetch data from your database table
  $results = getData("SELECT * FROM users");

  // // set field table by fetching the database
  // $html = "<table><thead><tr><th>ID</th><th>Name</th><th>PHONE</th><th>INSTITUTION</th><th>STATUS</th></tr></thead><tbody>";

  // foreach($results as $res) {
  //   $html .= "<tr>";
  //   // $html .= "<td>". $res['createdAt'] ."</td>";
  //   $html .= "<td>". $res['fullname'] ."</td>";
  //   $html .= "<td>". $res['email'] ."</td>";
  //   $html .= "<td>". $res['phone'] ."</td>";
  //   $html .= "<td>". $res['instansi'] ."</td>";
  //   $html .= "<td>". $res['status'] ."</td>";
  //   $html .= "</tr>";
  // }

  // $html .= "</tbody></table>";

  // // Set the header for the download
  // // header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  // header('Content-Type: application/csv');
  // header('Content-Disposition: attachment;filename="exported_data.csv"');
  // header('Cache-Control: max-age=0');

  // echo $html;

  // handle if array = 0
  if(empty($results)) {
    echo "
      <script>
        alert('the data is empty');
        window.location.href = '../index.php';
      </script>
    ";
  }

  // Create a file pointer
  $fp = fopen('php://memory', 'w');

  // set column header
  $headers = array('CREATED_AT', 'FULLNAME', 'EMAIL', 'PHONE', 'INSTANSI', 'STATUS', 'STATUS VERIFIKASI');
  fputcsv($fp, $headers, ",");

  // Output each row of the data, format line as csv and write to file pointer 
  foreach ($results as $key => $result) {
    $status = ($result['status_id'] === "0") ? 'registered' : 'scanned';
    $status_verify = ($result['status_verifikasi'] === "0") ? 'unverified' : 'verified';
    $body = array($result['created_at'], $result['fullname'], $result['email'], $result['phone'], $result['instansi'], $status, $status_verify);
    fputcsv($fp, $body);
  }

  // Move back to beginning of file
  fseek($fp, 0);

  // Set headers to download file rather than displayed
  header('Content-Type: text/csv');
  header('Content-Disposition: attachment;filename="users-data.csv"');
  header('Cache-Control: max-age=0');

  //output all remaining data on a file pointer
  fpassthru($fp);

  exit;
?>