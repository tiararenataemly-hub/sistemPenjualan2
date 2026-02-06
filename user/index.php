<?php
include 'header.php';
include '../koneksi.php';
?>

<style>
  body {
    background-color: #eef3ef; /* sage background */
  }

  /* Alert */
  .alert-info {
    background-color: #dbe7df;
    border: none;
    color: #2f4f44;
    font-weight: 600;
  }

  /* Panel umum */
  .panel {
    border-radius: 16px;
    border: none;
    box-shadow: 0 4px 10px rgba(0,0,0,0.06);
  }

  .panel-heading {
    border-radius: 16px;
    color: #ffffff !important;
  }

  /* === Sage Green Dominan === */
  .panel-sage-main {
    background: linear-gradient(135deg, #9fbaa9, #6f8f7e);
  }

  .panel-sage-medium {
    background: linear-gradient(135deg, #b7cdbd, #8fae9a);
  }

  .panel-sage-soft {
    background: linear-gradient(135deg, #e4efe8, #c9d8cc);
    color: #2f4f44 !important;
  }

  .panel-heading h1 {
    font-size: 34px;
    margin: 0;
  }

  /* Tabel */
  table th {
    background-color: #6f8f7e;
    color: #ffffff;
    text-align: center;
  }

  table td {
    vertical-align: middle !important;
    color: #2f4f44;
  }

  .table-striped > tbody > tr:nth-child(odd) {
    background-color: #f2f7f3;
  }

  h4 {
    color: #2f4f44;
    font-weight: 700;
  }
</style>

<div class="container">

  <div class="alert alert-info text-center">
    <h4><b>Selamat Datang!</b> di Sistem Informasi Penjualan</h4>
  </div>

  <div class="row">

    <!-- Jumlah User -->
    <div class="col-md-4">
      <div class="panel">
        <div class="panel-heading panel-sage-main">
          <h1>
            <i class="glyphicon glyphicon-user"></i>
            <span class="pull-right">
              <?php
                $user = mysqli_query($koneksi, "SELECT * FROM user");
                echo mysqli_num_rows($user);
              ?>
            </span>
          </h1>
          Jumlah User
        </div>
      </div>
    </div>

    <!-- Jumlah Barang -->
    <div class="col-md-4">
      <div class="panel">
        <div class="panel-heading panel-sage-medium">
          <h1>
            <i class="glyphicon glyphicon-th-large"></i>
            <span class="pull-right">
              <?php
                $barang = mysqli_query($koneksi, "SELECT * FROM barang");
                echo mysqli_num_rows($barang);
              ?>
            </span>
          </h1>
          Jumlah Barang
        </div>
      </div>
    </div>

    <!-- Jumlah Penjualan -->
    <div class="col-md-4">
      <div class="panel">
        <div class="panel-heading panel-sage-soft">
          <h1>
            <i class="glyphicon glyphicon-shopping-cart"></i>
            <span class="pull-right">
              <?php
                $jual = mysqli_query($koneksi, "SELECT * FROM penjualan");
                echo mysqli_num_rows($jual);
              ?>
            </span>
          </h1>
          Total Penjualan
        </div>
      </div>
    </div>

  </div>
</div>

<div class="panel">
  <div class="panel-heading panel-sage-main">
    <h4 style="color:white;">Riwayat Transaksi Penjualan Terakhir</h4>
  </div>

  <div class="panel-body">
    <table class="table table-bordered table-striped">
      <tr>
        <th width="1%">NO</th>
        <th>Invoice</th>
        <th>Tanggal</th>
        <th>Nama Barang</th>
        <th>Harga Barang</th>
        <th>Total Harga</th>
        <th>Kasir</th>
      </tr>

      <?php
      $data = mysqli_query($koneksi,"
        SELECT 
          penjualan.*,
          barang.nama_barang,
          barang.harga_jual,
          user.username
        FROM penjualan
        JOIN barang ON penjualan.id_barang = barang.id_barang
        JOIN user ON penjualan.user_id = user.user_id
        ORDER BY penjualan.id_jual DESC
        LIMIT 10
      ");

      $no = 1;
      while ($d = mysqli_fetch_assoc($data)){
      ?>
      <tr>
        <td class="text-center"><?php echo $no++; ?></td>
        <td>INV-<?php echo $d['id_jual']; ?></td>
        <td><?php echo $d['tgl_jual']; ?></td>
        <td><?php echo $d['nama_barang']; ?></td>
        <td><?php echo "Rp. ".number_format($d['harga_jual']); ?></td>
        <td><?php echo "Rp. ".number_format($d['total_harga']); ?></td>
        <td><?php echo $d['username']; ?></td>
      </tr>
      <?php } ?>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>
