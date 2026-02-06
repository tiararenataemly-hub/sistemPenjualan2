<?php
include 'header.php';
include '../koneksi.php';

$id = $_GET['id'];
$u  = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM user WHERE user_id='$id'"));
?>

<style>
body{background:#eef5f0}
.panel{border:none;border-radius:14px;box-shadow:0 4px 10px rgba(0,0,0,.06)}
.panel-primary>.panel-heading{background:#6f8f7e;color:#fff}
label{color:#2f4f44;font-weight:600}
.btn-primary{background:#8fb7a1;border-color:#8fb7a1}
.btn-danger{background:#9aaea2;border-color:#9aaea2}
</style>

<div class="container">
  <div class="panel panel-primary">
    <div class="panel-heading"><h4>Edit User</h4></div>
    <div class="panel-body">
      <form method="post" action="user_update.php">

        <input type="hidden" name="user_id" value="<?php echo $u['user_id']; ?>">

        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" value="<?php echo $u['username']; ?>" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Password</label>
          <input type="text" name="password" value="<?php echo $u['password']; ?>" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Nama User</label>
          <input type="text" name="user_nama" value="<?php echo $u['user_nama']; ?>" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Status</label>
          <select name="user_status" class="form-control">
            <option value="1" <?php if($u['user_status']=='1') echo "selected"; ?>>Aktif</option>
            <option value="2" <?php if($u['user_status']=='2') echo "selected"; ?>>Nonaktif</option>
          </select>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="user.php" class="btn btn-danger">Kembali</a>

      </form>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
