<?php
include 'koneksi.php';

$username = $_POST['username'];
$package  = $_POST['package'];
$payment  = $_POST['payment'];
$location = $_POST['location'];
$time     = $_POST['time'];
$details  = $_POST['details'];

// INSERT to database
$query = "INSERT INTO clients (username, package, payment, location, time, details)
          VALUES ('$username', '$package', '$payment', '$location', '$time', '$details')";

if (mysqli_query($koneksi, $query)) {
    header("Location: clientlist.php");
    exit;
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
