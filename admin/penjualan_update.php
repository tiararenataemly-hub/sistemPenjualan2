<?php
include '../koneksi.php';

$id_jual   = $_POST['id_jual'];
$tgl_jual  = $_POST['tgl_jual'];
$id_barang = $_POST['id_barang'];

// ambil harga barang
$q = mysqli_query($koneksi,"SELECT harga_jual FROM barang WHERE id_barang='$id_barang'");
$b = mysqli_fetch_assoc($q);

$total = $b['harga_jual']; // 1 barang

mysqli_query($koneksi,"
  UPDATE penjualan SET
    tgl_jual    = '$tgl_jual',
    id_barang   = '$id_barang',
    total_harga = '$total'
  WHERE id_jual = '$id_jual'
");

header("location:penjualan.php");
