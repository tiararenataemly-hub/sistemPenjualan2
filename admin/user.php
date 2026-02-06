<?php
include 'header.php';
include '../koneksi.php';

$data = mysqli_query($koneksi, "SELECT * FROM user ORDER BY user_id DESC");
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

  /* Table */
  .table th{
    background:#dfeae3;
    color:#2f4f44;
  }

  .table-striped>tbody>tr:nth-of-type(odd){
    background:#f5faf7;
  }

  /* Label */
  .label-success{
    background:#8fb7a1;
  }

  .label-danger{
    background:#a8bdb2;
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

  .btn-warning{
    background:#b5cbbf;
    border-color:#b5cbbf;
    color:#2f4f44;
  }

  .btn-danger{
    background:#9aaea2;
    border-color:#9aaea2;
  }
</style>

<div class="container">
  <div class="panel panel-primary">
    <div class="panel-heading">
      <h4>Data User</h4>
    </div>

    <div class="panel-body">

      <a href="user_tambah.php" class="btn btn-primary btn-sm">
        <i class="glyphicon glyphicon-plus"></i> Tambah User
      </a>

      <br><br>

      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th width="5%">No</th>
            <th>Username</th>
            <th>Nama User</th>
            <th>Status</th>
            <th width="18%">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $no = 1;
          while($u = mysqli_fetch_assoc($data)){ 
          ?>
          <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $u['username']; ?></td>
            <td><?php echo $u['user_nama']; ?></td>
            <td>
              <?php 
                echo ($u['user_status'] == '1') 
                  ? '<span class="label label-success">Aktif</span>' 
                  : '<span class="label label-danger">Nonaktif</span>';
              ?>
            </td>
            <td>
              <a href="user_edit.php?id=<?php echo $u['user_id']; ?>" class="btn btn-warning btn-xs">
                <i class="glyphicon glyphicon-edit"></i>
              </a>

              <a href="user_hapus.php?id=<?php echo $u['user_id']; ?>"
                 onclick="return confirm('Yakin ingin menghapus user ini?')"
                 class="btn btn-danger btn-xs">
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
