<!DOCTYPE html>
<html>
<head>
    <title>Invoice Penjualan</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
</head>
<body>

<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
}

include '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,"
    SELECT 
        penjualan.*,
        barang.nama_barang,
        barang.harga_jual,
        user.user_nama
    FROM penjualan
    JOIN barang ON penjualan.id_barang = barang.id_barang
    JOIN user ON penjualan.user_id = user.user_id
    WHERE penjualan.id_jual = '$id'
");


$d = mysqli_fetch_array($data);
?>

<div class="col-md-10 col-md-offset-1">

    <center>
        <h2>TOKO RPL</h2>
        <h4>INVOICE PENJUALAN</h4>
    </center>

    <a href="penjualan_invoice_cetak.php?id=<?= $id ?>"
       target="_blank"
       class="btn btn-primary pull-right">
        <i class="glyphicon glyphicon-print"></i> Cetak
    </a>

    <br><br>

    <table class="table">
        <tr>
            <th width="25%">No Invoice</th>
            <th width="5%">:</th>
            <th>INV-<?= $d['id_jual']; ?></th>
        </tr>
        <tr>
            <th>Tanggal Penjualan</th>
            <th>:</th>
            <th><?= $d['tgl_jual']; ?></th>
        </tr>
        <tr>
            <th>Kasir</th>
            <th>:</th>
            <th><?= $d['user_nama']; ?></th>
        </tr>
    </table>

    <h4 class="text-center">Detail Barang</h4>

    <table class="table table-bordered table-striped">
        <tr>
            <th>Nama Barang</th>
            <th width="25%">Harga</th>
        </tr>
        <tr>
            <td><?= $d['nama_barang']; ?></td>
            <td>Rp. <?= number_format($d['harga_jual']); ?></td>
        </tr>
        <tr>
            <th class="text-right">Total Bayar</th>
            <th>Rp. <?= number_format($d['total_harga']); ?></th>
        </tr>
    </table>

    <br>

    <center>
        <i>"Terima Kasih Telah Berbelanja"</i>
    </center>

</div>

</body>
</html>
