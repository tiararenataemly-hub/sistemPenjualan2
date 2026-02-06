<?php
include '../koneksi.php';

$id          = $_POST['user_id'];
$username    = $_POST['username'];
$password    = $_POST['password'];
$user_nama   = $_POST['user_nama'];
$user_status = $_POST['user_status'];

mysqli_query($koneksi,"
  UPDATE user SET
    username='$username',
    password='$password',
    user_nama='$user_nama',
    user_status='$user_status'
  WHERE user_id='$id'
");

header("location:user.php");
