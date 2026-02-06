<?php
include 'header.php';
include '../koneksi.php';

$barang = mysqli_query($koneksi,"SELECT * FROM barang");
?>

<style>
  body{
    background:#eef5f0;
  }

  /* Panel */
  .panel{
    border:none;
    border-radius:14px;
    box-shadow:0 4px 10px rgba(0,0,0,0.06);
  }

  .panel-primary>.panel-heading{
    background:#6f8f7e;
    border-color:#6f8f7e;
    color:#fff;
    border-radius:14px 14px 0 0;
  }

  /* Form */
  label{
    color:#2f4f44;
    font-weight:600;
  }

  .form-control{
    border-radius:8px;
    border:1px solid #cdded3;
  }

  .form-control:focus{
    border-color:#8fb7a1;
    box-shadow:0 0 5px rgba(143,183,161,0.5);
  }

  /* Button */
  .btn-primary{
    background:#8fb7a1;
    border-color:#8fb7a1;
  }

  .btn-primary:hover{
    background:#7aa892;
    border-color:#7aa892;
  }

  .btn-danger{
    background:#9aaea2;
    border-color:#9aaea2;
  }

  .btn-danger:hover{
    background:#859b8f;
    border-color:#859b8f;
  }
</style>

<div class="container">
    <div class="panel panel-primary">
        <div class="panel-heading">
            <h4>Tambah Transaksi Penjualan</h4>
        </div>

        <div class="panel-body">
            <form method="post" action="penjualan_aksi.php">

                <div class="form-group">
                    <label>Nama Barang</label>
                    <select name="id_barang" class="form-control" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php while($b = mysqli_fetch_assoc($barang)){ ?>
                            <option value="<?php echo $b['id_barang']; ?>">
                                <?php echo $b['nama_barang']; ?> (Stok: <?php echo $b['stok']; ?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jumlah Jual</label>
                    <input type="number" name="jumlah" class="form-control" min="1" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Jual</label>
                    <input type="date" name="tgl_jual" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="glyphicon glyphicon-save"></i> Simpan
                </button>
                <a href="penjualan.php" class="btn btn-danger">
                    <i class="glyphicon glyphicon-arrow-left"></i> Kembali
                </a>

            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
