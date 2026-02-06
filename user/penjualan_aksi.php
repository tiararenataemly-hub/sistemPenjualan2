<?php
session_start();
include '../koneksi.php';

$id_barang = $_POST['id_barang'];
$jumlah    = $_POST['jumlah'];
$tgl_jual  = $_POST['tgl_jual'];
$user_id   = $_SESSION['user_id'];

// ambil data barang
$q = mysqli_query($koneksi,"SELECT * FROM barang WHERE id_barang='$id_barang'");
$b = mysqli_fetch_assoc($q);

$harga = $b['harga_jual'];
$stok  = $b['stok'];

// cek stok
if($jumlah > $stok){
	echo "<script>alert('Stok tidak cukup!');history.back();</script>";
	exit;
}

$total_harga = $harga * $jumlah;

// simpan ke tabel penjualan
mysqli_query($koneksi,"
	INSERT INTO penjualan (id_barang, tgl_jual, total_harga, user_id)
	VALUES ('$id_barang','$tgl_jual','$total_harga','$user_id')
");

// kurangi stok barang
mysqli_query($koneksi,"
	UPDATE barang SET stok = stok - $jumlah
	WHERE id_barang='$id_barang'
");

header("Location: penjualan.php");