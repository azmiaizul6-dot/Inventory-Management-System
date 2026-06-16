<?php
require_once '../config/database.php';
require_once '../config/session.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        header("Location: ../pages/admin/dashboard.php");
    } else {
        header("Location: ../pages/user/dashboard.php");
    }
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = escape($conn, $_POST['username']);
    $email = escape($conn, $_POST['email']);
    $password = escape($conn, $_POST['password']);
    $password_confirm = escape($conn, $_POST['password_confirm']);
    $nama_lengkap = escape($conn, $_POST['nama_lengkap']);
    $no_telepon = escape($conn, $_POST['no_telepon']);
    
    if (empty($username) || empty($email) || empty($password) || empty($nama_lengkap)) {
        $error = "Semua field harus diisi!";
    } elseif ($password !== $password_confirm) {
        $error = "Password tidak cocok!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        $check_username = $conn->query("SELECT id FROM users WHERE username = '$username'");
        if ($check_username->num_rows > 0) {
            $error = "Username sudah terdaftar!";
        } else {
            $check_email = $conn->query("SELECT id FROM users WHERE email = '$email'");
            if ($check_email->num_rows > 0) {
                $error = "Email sudah terdaftar!";
            } else {
                $sql = "INSERT INTO users (username, password, email, nama_lengkap, no_telepon, role, status) 
                        VALUES ('$username', '$password', '$email', '$nama_lengkap', '$no_telepon', 'user', 'aktif')";
                
                if ($conn->query($sql)) {
                    $success = "Registrasi berhasil! Silakan login dengan akun baru Anda.";
                } else {
                    $error = "Terjadi kesalahan saat registrasi!";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Manajemen Inventaris</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        body { background: linear-gradient(to bottom right, #0f172a, #1e293b); }
        .glass { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); border-radius: 20px; }
        .input-base { width: 100%; padding: 10px 16px; border-radius: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; outline: none; transition: all 0.3s; } .input-base::placeholder { color: rgba(255,255,255,0.5); } .input-base:focus { box-shadow: 0 0 0 2px rgba(59,130,246,0.5); }
        .label-base { display: block; font-size: 14px; font-weight: 600; color: rgba(255,255,255,0.8); margin-bottom: 8px; }
        .btn { padding: 10px 24px; border-radius: 12px; font-weight: 600; transition: all 0.3s; display: inline-flex; align-items: center; justify-content: center; border: none; cursor: pointer; width: 100%; }
        .btn-primary { background: #3B82F6; color: white; } .btn-primary:hover { background: #2563EB; }
        .btn-outline { border: 2px solid rgba(255,255,255,0.3); color: white; background: transparent; } .btn-outline:hover { background: rgba(255,255,255,0.1); }
        .alert { padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; border: 1px solid; }
        .alert-danger { background: rgba(239,68,68,0.2); border-color: rgba(239,68,68,0.3); color: #fca5a5; }
        .alert-success { background: rgba(34,197,94,0.2); border-color: rgba(34,197,94,0.3); color: #86efac; }
    </style>
</head>
<body>
    <div class="min-h-screen flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-500 rounded-2xl mb-4">
                    <span class="text-3xl">📦</span>
                </div>
                <h1 class="text-3xl font-bold text-white">Inventaris</h1>
                <p class="text-white/70 mt-2">Daftar Akun Baru</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <div>❌ <?php echo $error; ?></div>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <div>✅ <?php echo $success; ?></div>
                </div>
                <div class="text-center">
                    <a href="login.php" class="btn btn-primary">Ke Halaman Login</a>
                </div>
            <?php else: ?>

            <div class="glass p-8">
                <form method="POST">
                    <div class="mb-4">
                        <label class="label-base">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap" class="input-base" required>
                    </div>

                    <div class="mb-4">
                        <label class="label-base">Username</label>
                        <input type="text" name="username" placeholder="Masukkan username" class="input-base" required>
                    </div>

                    <div class="mb-4">
                        <label class="label-base">Email</label>
                        <input type="email" name="email" placeholder="Masukkan email" class="input-base" required>
                    </div>

                    <div class="mb-4">
                        <label class="label-base">No Telepon</label>
                        <input type="tel" name="no_telepon" placeholder="Masukkan nomor telepon" class="input-base">
                    </div>

                    <div class="mb-4">
                        <label class="label-base">Password</label>
                        <input type="password" name="password" placeholder="Minimal 6 karakter" class="input-base" required>
                    </div>

                    <div class="mb-6">
                        <label class="label-base">Konfirmasi Password</label>
                        <input type="password" name="password_confirm" placeholder="Ulangi password" class="input-base" required>
                    </div>

                    <div class="flex items-start gap-2 mb-6">
                        <input type="checkbox" id="terms" class="w-4 h-4 mt-1" required>
                        <label for="terms" class="text-sm text-white/70">
                            Saya setuju dengan Syarat & Ketentuan
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary mb-4">Daftar</button>
                </form>
            </div>

            <div class="text-center mt-6">
                <p class="text-white/70">
                    Sudah punya akun? 
                    <a href="login.php" class="text-blue-400 hover:text-blue-300 font-semibold transition-colors">Login sekarang</a>
                </p>
            </div>

            <?php endif; ?>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>