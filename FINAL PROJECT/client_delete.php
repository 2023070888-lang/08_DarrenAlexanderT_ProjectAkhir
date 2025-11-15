<?php

include 'koneksi.php';
$id = $_GET['id'];

mysqli_query($koneksi, "delete from clients where id='$id'");
header("location:clientlist.php");
?>