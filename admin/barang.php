<?php
include 'header.php';
include '../koneksi.php';
?>

<style>
  body {
    background-color: #eef5f0; /* sage background */
  }

  /* Panel */
  .panel {
    border-radius: 14px;
    border: none;
    box-shadow: 0 4px 10px rgba(0,0,0,0.06);
  }

  .panel-primary > .panel-heading {
    background: linear-gradient(135deg, #7fa795, #4f7665);
    border: none;
    color: #ffffff;
  }

  /* Tombol */
  .btn-primary {
    background-color: #6f8f7e;
    border-color: #6f8f7e;
  }

  .btn-primary:hover {
    background-color: #587e6c;
    border-color: #587e6c;
  }

  .btn-warning {
    background-color: #a6bfae;
    border-color: #a6bfae;
    color: #2f4f44;
  }

  .btn-danger {
    background-color: #c26a6a;
    border-color: #c26a6a;
  }

  /* Tabel */
  table th {
    background-color: #6f8f7e;
    color: #ffffff;
    text-align: center;
  }

  table td {
    color: #2f4f44;
    vertical-align: middle !important;
  }

  .table-striped > tbody > tr:nth-child(odd) {
    background-color: #f1f7f3;
  }
</style>

<div class="container">

  <div class="panel panel-primary">
    <div class="panel-heading">
      <h4>Data Barang</h4>
    </div>

    <div class="panel-body">

      <!-- Tombol tambah -->
      <a href="barang_tambah.php" class="btn btn-primary btn-sm">
        <i class="glyphicon glyphicon-plus"></i> Tambah Barang
      </a>

      <br><br>

      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Stok</th>
            <th width="150">Aksi</th>
          </tr>
        </thead>

        <tbody>
          <?php
          $no = 1;
          $data = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id_barang DESC");
          while ($d = mysqli_fetch_array($data)) {
          ?>
          <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $d['nama_barang']; ?></td>
            <td>Rp <?php echo number_format($d['harga_beli']); ?></td>
            <td>Rp <?php echo number_format($d['harga_jual']); ?></td>
            <td><?php echo $d['stok']; ?></td>
            <td>
              <a href="barang_edit.php?id=<?php echo $d['id_barang']; ?>" class="btn btn-warning btn-sm">
                <i class="glyphicon glyphicon-edit"></i>
              </a>
              <a href="barang_hapus.php?id=<?php echo $d['id_barang']; ?>"
                 onclick="return confirm('Yakin hapus data?')"
                 class="btn btn-danger btn-sm">
                <i class="glyphicon glyphicon-trash"></i>
              </a>
            </td>
          </tr>
          <?php } ?>
        </tbody>

      </table>

    </div>
  </div>

</div>

<?php include 'footer.php'; ?>
