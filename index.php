<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Sistem Penjualan</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body{
            background: linear-gradient(135deg, #8fb7a1, #6f8f7e);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card{
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .login-card h3{
            font-weight: bold;
            margin-bottom: 10px;
            color: #2f4f44;
        }
        .login-card p{
            color: #6b8f7d;
            margin-bottom: 25px;
        }
        .btn-login{
            background: #8fb7a1;
            color: #fff;
            font-weight: bold;
        }
        .btn-login:hover{
            background: #7aa892;
            color: #fff;
        }
        .fa-store{
            color: #6f8f7e;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center">
        <i class="fas fa-store fa-3x mb-3"></i>
        <h3>Warung Sembako</h3>
        <p>Sistem Penjualan</p>
    </div>

    <?php if(isset($_GET['pesan']) && $_GET['pesan']=="gagal"){ ?>
        <div class="alert alert-danger text-center">
            Username atau Password salah!
        </div>
    <?php } ?>

    <form method="post" action="login.php">
        <div class="form-group mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username">
        </div>

        <div class="form-group mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password">
        </div>

        <button type="submit" class="btn btn-login w-100">
            <i class="fas fa-sign-in-alt"></i> Login
        </button>
    </form>

    <div class="text-center mt-3">
        <small>© <?= date('Y'); ?> Sistem Penjualan Warung Sembako</small>
    </div>
</div>

</body>
</html>
