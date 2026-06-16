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
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = escape($conn, $_POST['username']);
    $password = escape($conn, $_POST['password']);
    
    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } else {
        $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password' AND status = 'aktif'";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            logAktivitas($conn, $user['id'], 'LOGIN', 'Auth');
            
            if ($user['role'] == 'admin') {
                header("Location: ../pages/admin/dashboard.php");
            } else {
                header("Location: ../pages/user/dashboard.php");
            }
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Manajemen Inventaris</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        body { background: linear-gradient(to bottom right, #0f172a, #1e293b); }
        .glass { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); border-radius: 20px; box-shadow: 0 8px 32px rgba(31,38,135,0.37); }
        .input-base { width: 100%; padding: 10px 16px; border-radius: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; outline: none; transition: all 0.3s; } .input-base::placeholder { color: rgba(255,255,255,0.5); } .input-base:focus { ring: 2px; box-shadow: 0 0 0 2px rgba(59,130,246,0.5); }
        .label-base { display: block; font-size: 14px; font-weight: 600; color: rgba(255,255,255,0.8); margin-bottom: 8px; }
        .btn { padding: 10px 24px; border-radius: 12px; font-weight: 600; transition: all 0.3s; display: inline-flex; align-items: center; justify-content: center; border: none; cursor: pointer; width: 100%; }
        .btn-primary { background: #3B82F6; color: white; } .btn-primary:hover { background: #2563EB; }
        .alert { padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; border: 1px solid; }
        .alert-danger { background: rgba(239,68,68,0.2); border-color: rgba(239,68,68,0.3); color: #fca5a5; }
        .animate-fade-in { animation: fadeIn 0.5s ease-out; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body>
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-md">
            <div class="text-center mb-8 animate-fade-in">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-500 rounded-2xl mb-4">
                    <span class="text-3xl">📦</span>
                </div>
                <h1 class="text-3xl font-bold text-white">Inventaris</h1>
                <p class="text-white/70 mt-2">Manajemen Stok Profesional</p>
            </div>

            <div id="alert-container"></div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <div>❌ <?php echo $error; ?></div>
                </div>
            <?php endif; ?>

            <div class="glass p-8">
                <form method="POST">
                    <div class="mb-5">
                        <label class="label-base">Username</label>
                        <input type="text" name="username" placeholder="Masukkan username" class="input-base" required>
                    </div>

                    <div class="mb-6">
                        <label class="label-base">Password</label>
                        <input type="password" name="password" placeholder="Masukkan password" class="input-base" required>
                    </div>

                    <div class="flex items-center gap-2 mb-6">
                        <input type="checkbox" id="remember" class="w-4 h-4">
                        <label for="remember" class="text-sm text-white/70">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn btn-primary mb-4">Login</button>
                </form>

                <div class="border-t border-white/10 pt-4">
                    <p class="text-xs text-white/50 mb-2">Demo Credentials:</p>
                    <p class="text-xs text-white/70 mb-1"><strong>Admin:</strong> admin / admin123</p>
                    <p class="text-xs text-white/70"><strong>User:</strong> user1 / user123</p>
                </div>
            </div>

            <div class="text-center mt-6">
                <p class="text-white/70">
                    Belum punya akun? 
                    <a href="register.php" class="text-blue-400 hover:text-blue-300 font-semibold transition-colors">Daftar sekarang</a>
                </p>
            </div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>