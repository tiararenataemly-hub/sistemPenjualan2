<?php
include 'header.php';
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");
$d = mysqli_fetch_array($data);
?>

<div class="container">
    <h3 class="text-center">Edit Data Barang</h3>
    <br>

    <div class="col-md-6 col-md-offset-3">
        <form method="post" action="barang_update.php">

            <div class="form-group">
                <label>ID Barang</label>
                <input type="text" name="id_barang" class="form-control"
                       value="<?php echo $d['id_barang']; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control"
                       value="<?php echo $d['nama_barang']; ?>" required>
            </div>

            <div class="form-group">
                <label>Harga Beli</label>
                <input type="number" name="harga_beli" class="form-control"
                       value="<?php echo $d['harga_beli']; ?>" required>
            </div>

            <div class="form-group">
                <label>Harga Jual</label>
                <input type="number" name="harga_jual" class="form-control"
                       value="<?php echo $d['harga_jual']; ?>" required>
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control"
                       value="<?php echo $d['stok']; ?>" required>
            </div>

            <br>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="barang.php" class="btn btn-default">Batal</a>

        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
