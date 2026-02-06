<!DOCTYPE html>
<html>
<head>
    <title>Ganti Password</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">

    <style>
        body {
            background-color: #f4f7f5;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            width: 100%;
            max-width: 380px;
            background: #ffffff;
            border: 1px solid #c9ded6;
            border-radius: 6px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        .card-header {
            background-color: #7da89b;
            color: #fff;
            text-align: center;
            font-weight: bold;
            padding: 12px;
            font-size: 16px;
        }

        .btn-primary {
            background-color: #7da89b;
            border-color: #7da89b;
        }

        .btn-primary:hover {
            background-color: #6a9689;
        }

        .btn-secondary {
            background-color: #b7cfc5;
            border-color: #b7cfc5;
            color: #2f4f45;
        }

        .btn-secondary:hover {
            background-color: #a5c2b7;
        }

        .btn-group {
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>

<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}
?>

<div class="card">
    <div class="card-header">
        GANTI PASSWORD
    </div>

    <div class="card-body" style="padding:20px">

        <!-- Pesan -->
        <?php
        if (isset($_GET['pesan'])) {
            if ($_GET['pesan'] == "lama_salah") {
                echo "<div class='alert alert-danger'>Password lama salah!</div>";
            } elseif ($_GET['pesan'] == "tidak_sama") {
                echo "<div class='alert alert-warning'>Password baru tidak sama!</div>";
            } elseif ($_GET['pesan'] == "berhasil") {
                echo "<div class='alert alert-success'>Password berhasil diganti</div>";
            }
        }
        ?>

        <form method="post" action="ganti_password_aksi.php">
            <div class="form-group">
                <label>Password Lama</label>
                <input type="password" name="password_lama" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Password Baru</label>
                <input type="password" name="password_baru" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Ulangi Password Baru</label>
                <input type="password" name="password_ulang" class="form-control" required>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary btn-block">
                    Simpan
                </button>
                <a href="index.php" class="btn btn-secondary btn-block">
                    Kembali
                </a>
            </div>
        </form>

    </div>
</div>

</body>
</html>
