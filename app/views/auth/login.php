<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Manajemen Destinasi</title>
    <!-- Kita pinjam style.css utama -->
    <link rel="stylesheet" href="style.css">
    <style>
        /* Style khusus untuk halaman login */
        body {
            background-color: #f4f4f4;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .login-card {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h2 style="text-align: center; color: #007bff;">Login Manajemen Wisata</h2>
        <p style="text-align: center; color: #666;">Silakan login untuk melanjutkan</p>
        
        <?php
        // Tampilkan pesan error jika login gagal
        if (isset($_SESSION['flash_message'])) {
            echo '<div class="alert alert-danger">' . $_SESSION['flash_message'] . '</div>';
            unset($_SESSION['flash_message']);
        }
        ?>

        <form action="index.php?c=auth&a=authenticate" method="POST">
            <!-- Token CSRF Wajib ada -->
            <?php echo Csrf::input(); ?>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
        </form>
        
        <div style="display:flex; justify-content:space-between; gap:10px; margin-top: 12px;">
            <a href="web_create_user.php" class="btn btn-secondary" style="flex:1; text-align:center; padding:10px; display:inline-block; text-decoration:none;">Buat Akun</a>
            <a href="web_create_user.php?role=manager" class="btn btn-outline" style="flex:1; text-align:center; padding:10px; display:inline-block; text-decoration:none;">Daftar sebagai Manager</a>
        </div>

        <div style="text-align: center; margin-top: 20px;">
            <p style="font-size: 0.9em; color: #777;">
                Email Admin: <b>admin@wisata.com</b><br>
                Email Manager: <b>manager@kemala.com</b><br>
                Email User: <b>budi@gmail.com</b><br>
                Password (semua): <b>password123</b>
            </p>
        </div>
    </div>

</body>
</html>