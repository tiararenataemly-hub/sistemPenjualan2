<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
    <style>
        body{
            font-size:12px;
        }
        h3{
            margin-bottom:5px;
        }
        hr{
            margin:10px 0;
        }
    </style>
</head>
<body onload="window.print()">

<?php
include '../koneksi.php';

$dari   = $_GET['dari'];
$sampai = $_GET['sampai'];
?>

<center>
    <h3>LAPORAN PENJUALAN</h3>
    <p>Periode: <b><?php echo $dari; ?></b> s/d <b><?php echo $sampai; ?></b></p>
</center>

<hr>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th width="1%">No</th>
            <th>Invoice</th>
            <th>Tanggal</th>
            <th>Barang</th>
            <th>Harga Jual</th>
            <th>Jumlah</th>
            <th>Total</th>
            <th>Kasir</th>
        </tr>
    </thead>
    <tbody>

<?php
$data = mysqli_query($koneksi, "
    SELECT
        p.id_jual,
        p.tgl_jual,
        p.total_harga,
        b.nama_barang,
        b.harga_jual,
        u.user_nama
    FROM penjualan p
    JOIN barang b ON p.id_barang = b.id_barang
    JOIN user u ON p.user_id = u.user_id
    WHERE p.tgl_jual BETWEEN '$dari' AND '$sampai'
    ORDER BY p.id_jual DESC
");

$no = 1;
$grand = 0;

while ($d = mysqli_fetch_array($data)) {

    $harga = (int)$d['harga_jual'];
    $total = (int)$d['total_harga'];

    // jumlah dihitung karena tidak ada kolom jumlah di tabel penjualan
    $jumlah = ($harga > 0) ? ($total / $harga) : 0;

    $grand += $total;
?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td>INVOICE-<?php echo $d['id_jual']; ?></td>
            <td><?php echo $d['tgl_jual']; ?></td>
            <td><?php echo $d['nama_barang']; ?></td>
            <td><?php echo "Rp. " . number_format($harga); ?></td>
            <td><?php echo $jumlah; ?></td>
            <td><?php echo "Rp. " . number_format($total); ?></td>
            <td><?php echo $d['user_nama']; ?></td>
        </tr>
<?php } ?>

        <tr>
            <th colspan="6" class="text-right">Grand Total</th>
            <th colspan="2"><?php echo "Rp. " . number_format($grand); ?></th>
        </tr>

    </tbody>
</table>

</body>
</html>
