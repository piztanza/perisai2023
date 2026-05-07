<?php
$conn = mysqli_connect('127.0.0.1', 'root', 'rootMYSQLpass2025!', 'perisa12_perisai');
// $conn = mysqli_connect('localhost', 'root', '', 'perisai');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>