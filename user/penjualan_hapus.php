<?php
include '../koneksi.php';

// ambil id dari URL
$id = $_GET['id'];

if($id==""){
  echo "<script>
        alert('ID transaksi tidak ditemukan!');
        history.back();
        </script>";
  exit;
}

// hapus data penjualan
mysqli_query($koneksi,"
  DELETE FROM penjualan 
  WHERE id_jual='$id'
");

// kembali ke halaman penjualan
header("location:penjualan.php");
