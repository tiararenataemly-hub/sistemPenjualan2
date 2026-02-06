<?php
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

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Invoice Penjualan</title>
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
        }
        table{
            width: 100%;
            border-collapse: collapse;
        }
        th, td{
            padding: 6px;
        }
        .border th, .border td{
            border: 1px solid #000;
        }
        .center{
            text-align: center;
        }
        .right{
            text-align: right;
        }
    </style>
</head>
<body onload="window.print()">

    <center>
        <h2>TOKO RPL</h2>
        <h4>INVOICE PENJUALAN</h4>
        <hr>
    </center>

    <table>
        <tr>
            <td width="30%">No Invoice</td>
            <td width="5%">:</td>
            <td>INV-<?= $d['id_jual']; ?></td>
        </tr>
        <tr>
            <td>Tanggal Penjualan</td>
            <td>:</td>
            <td><?= $d['tgl_jual']; ?></td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td>:</td>
            <td><?= $d['user_nama']; ?></td>
        </tr>
    </table>

    <br>

    <table class="border">
        <tr>
            <th>Nama Barang</th>
            <th>Harga</th>
        </tr>
        <tr>
            <td><?= $d['nama_barang']; ?></td>
            <td class="right">Rp. <?= number_format($d['harga_jual']); ?></td>
        </tr>
        <tr>
            <th class="right">Total Bayar</th>
            <th class="right">Rp. <?= number_format($d['total_harga']); ?></th>
        </tr>
    </table>

    <br><br>

    <center>
        <i>"Terima Kasih Atas Kepercayaan Anda"</i>
    </center>

</body>
</html>
