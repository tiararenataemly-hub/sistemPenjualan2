<?php
include '../koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>

<link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">

<style>
  body{
    background:#eef5f0;
  }

  .panel-primary>.panel-heading{
    background:#6f8f7e;
    border-color:#6f8f7e;
    color:#fff;
  }

  .btn-primary{
    background:#6f8f7e;
    border-color:#6f8f7e;
  }

  .btn-primary:hover{
    background:#5f7f6f;
    border-color:#5f7f6f;
  }

  label{
    color:#2f4f44;
  }

  .form-control:focus{
    border-color:#6f8f7e;
    box-shadow:0 0 5px rgba(111,143,126,.4);
  }
</style>

<script type="text/javascript" src="../assets/js/jquery.js"></script>
<script type="text/javascript" src="../assets/js/bootstrap.js"></script>

</head>
<body>

<div class="container">
    <h3 class="text-center">Form Tambah Barang</h3>
    <br>

    <div class="col-md-6 col-md-offset-3">
        <form method="post" action="barang_simpan.php">

            <div class="form-group">
                <label>ID Barang</label>
                <input type="text" name="id_barang" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Harga Beli</label>
                <input type="number" name="harga_beli" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Harga Jual</label>
                <input type="number" name="harga_jual" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" required>
            </div>

            <br>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="barang.php" class="btn btn-default">Kembali</a>

        </form>
    </div>
</div>

</body>
</html>
