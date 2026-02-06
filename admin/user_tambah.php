<?php include 'header.php'; ?>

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
    <div class="panel-heading"><h4>Tambah User</h4></div>
    <div class="panel-body">
      <form method="post" action="user_simpan.php">

        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Nama User</label>
          <input type="text" name="user_nama" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Status</label>
          <select name="user_status" class="form-control" required>
            <option value="1">Aktif</option>
            <option value="2">Nonaktif</option>
          </select>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="user.php" class="btn btn-danger">Kembali</a>

      </form>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
