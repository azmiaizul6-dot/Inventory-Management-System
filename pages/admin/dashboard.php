<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();
requireAdmin();

$stats = getStatistikDashboard($conn);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sistem Manajemen Inventaris</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        body { background: linear-gradient(to bottom right, #0f172a, #1e293b, #0f172a); }
        body.light-mode { background: linear-gradient(to bottom right, #f8fafc, #f1f5f9); }
        .glass { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); border-radius: 16px; }
        body.light-mode .glass { background: rgba(255,255,255,0.4); }
        .card { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); padding: 24px; border-radius: 16px; margin-bottom: 24px; }
        .card-stat { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); padding: 24px; border-radius: 16px; transition: all 0.3s; } .card-stat:hover { transform: translateY(-5px); }
        .sidebar { position: fixed; left: 0; top: 0; height: 100vh; width: 256px; background: rgba(15,23,42,0.4); backdrop-filter: blur(10px); border-right: 1px solid rgba(255,255,255,0.1); z-index: 40; padding-top: 80px; overflow-y-auto; }
        .sidebar-item { padding: 12px 24px; color: rgba(255,255,255,0.7); cursor: pointer; transition: all 0.3s; display: flex; align-items: center; gap: 12px; }
        .sidebar-item:hover { color: white; background: rgba(255,255,255,0.1); }
        .sidebar-item.active { background: rgba(59,130,246,0.2); color: #60a5fa; border-right: 4px solid #3B82F6; }
        .topbar { position: fixed; top: 0; left: 0; right: 0; height: 64px; background: rgba(15,23,42,0.4); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.1); padding: 0 24px; display: flex; align-items: center; justify-content: space-between; z-index: 30; }
        .btn { padding: 10px 16px; border-radius: 12px; font-weight: 600; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px; border: none; cursor: pointer; }
        .btn-primary { background: #3B82F6; color: white; } .btn-primary:hover { background: #2563EB; }
        .btn-secondary { background: #10B981; color: white; }
        .btn-sm { padding: 6px 12px; font-size: 12px; }
        .badge { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; border: 1px solid; }
        .badge-info { background: rgba(59,130,246,0.2); color: #93c5fd; border-color: rgba(59,130,246,0.3); }
        .badge-success { background: rgba(34,197,94,0.2); color: #86efac; border-color: rgba(34,197,94,0.3); }
        .text-white { color: white; }
        .text-white\/70 { color: rgba(255,255,255,0.7); }
        .lg\:ml-64 { margin-left: 256px; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="px-6 py-4 border-b border-white/10">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center text-white font-bold text-sm">📦</div>
                <span class="text-white font-bold">Inventaris</span>
            </div>
        </div>
        <nav class="mt-4">
            <a href="dashboard.php" class="sidebar-item active">
                <span>📊</span> Dashboard
            </a>
            <a href="produk.php" class="sidebar-item">
                <span>📦</span> Master Produk
            </a>
            <a href="kategori.php" class="sidebar-item">
                <span>🏷️</span> Kategori
            </a>
            <a href="gudang.php" class="sidebar-item">
                <span>🏭</span> Gudang
            </a>
            <a href="stok-masuk.php" class="sidebar-item">
                <span>📥</span> Stok Masuk
            </a>
            <a href="stok-keluar.php" class="sidebar-item">
                <span>📤</span> Stok Keluar
            </a>
            <a href="transfer.php" class="sidebar-item">
                <span>🚚</span> Transfer Stok
            </a>
            <a href="pengajuan-peminjaman.php" class="sidebar-item">
                <span>📋</span> Peminjaman
            </a>
            <a href="users.php" class="sidebar-item">
                <span>👥</span> Manajemen User
            </a>
            <a href="audit-trail.php" class="sidebar-item">
                <span>📝</span> Audit Trail
            </a>
            <a href="laporan.php" class="sidebar-item">
                <span>📊</span> Laporan
            </a>
            <a href="settings.php" class="sidebar-item">
                <span>⚙️</span> Settings
            </a>
        </nav>
    </div>

    <!-- Topbar -->
    <div class="topbar">
        <div class="flex items-center gap-3">
            <button onclick="toggleMobileSidebar()" class="text-white/70 hover:text-white lg:hidden">☰</button>
            <h1 class="text-white font-bold">Sistem Inventaris</h1>
        </div>
        <div class="flex items-center gap-4">
            <button onclick="toggleDarkMode()" class="text-white/70 hover:text-white">🌙</button>
            <div class="text-white/70 text-sm"><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></div>
            <a href="../../auth/logout.php" class="text-white/70 hover:text-white text-sm">🔒 Logout</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="lg:ml-64 pt-24 px-4 pb-8">
        <div class="max-w-7xl mx-auto">
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-white mb-2">Dashboard Admin</h1>
                <p class="text-white/70">Selamat datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>! 👋</p>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                <div class="card-stat">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-white/70 text-sm">Total Produk</p>
                            <p class="text-4xl font-bold text-blue-400 mt-2"><?php echo $stats['total_produk']; ?></p>
                        </div>
                        <span class="text-3xl">📦</span>
                    </div>
                </div>

                <div class="card-stat">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-white/70 text-sm">Total Stok</p>
                            <p class="text-4xl font-bold text-emerald-400 mt-2"><?php echo $stats['total_stok']; ?></p>
                        </div>
                        <span class="text-3xl">📊</span>
                    </div>
                </div>

                <div class="card-stat">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-white/70 text-sm">Total Gudang</p>
                            <p class="text-4xl font-bold text-cyan-400 mt-2"><?php echo $stats['total_gudang']; ?></p>
                        </div>
                        <span class="text-3xl">🏭</span>
                    </div>
                </div>
            </div>

            <!-- Quick Menu -->
            <div class="card">
                <h2 class="text-2xl font-bold text-white mb-6">Menu Cepat</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    <a href="produk.php" class="glass p-4 text-center hover:shadow-lg transition-all">
                        <div class="text-2xl mb-2">📦</div>
                        <p class="text-xs font-semibold text-white/80">Produk</p>
                    </a>
                    <a href="kategori.php" class="glass p-4 text-center hover:shadow-lg transition-all">
                        <div class="text-2xl mb-2">🏷️</div>
                        <p class="text-xs font-semibold text-white/80">Kategori</p>
                    </a>
                    <a href="gudang.php" class="glass p-4 text-center hover:shadow-lg transition-all">
                        <div class="text-2xl mb-2">🏭</div>
                        <p class="text-xs font-semibold text-white/80">Gudang</p>
                    </a>
                    <a href="stok-masuk.php" class="glass p-4 text-center hover:shadow-lg transition-all">
                        <div class="text-2xl mb-2">📥</div>
                        <p class="text-xs font-semibold text-white/80">Stok Masuk</p>
                    </a>
                    <a href="stok-keluar.php" class="glass p-4 text-center hover:shadow-lg transition-all">
                        <div class="text-2xl mb-2">📤</div>
                        <p class="text-xs font-semibold text-white/80">Stok Keluar</p>
                    </a>
                    <a href="transfer.php" class="glass p-4 text-center hover:shadow-lg transition-all">
                        <div class="text-2xl mb-2">🚚</div>
                        <p class="text-xs font-semibold text-white/80">Transfer</p>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="../../../assets/js/main.js"></script>
</body>
</html>