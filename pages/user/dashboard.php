<?php
require_once '../../../config/database.php';
require_once '../../../config/session.php';

requireLogin();

$pengajuan = fetchAll($conn, "SELECT pp.*, p.nama_produk, g.nama_gudang, u.nama_lengkap 
                               FROM pengajuan_peminjaman pp
                               JOIN produk p ON pp.produk_id = p.id
                               JOIN gudang g ON pp.gudang_id = g.id
                               JOIN users u ON pp.user_id = u.id
                               WHERE pp.user_id = {$_SESSION['user_id']}
                               ORDER BY pp.created_at DESC");

$produk = fetchAll($conn, "SELECT * FROM produk");
$gudang = fetchAll($conn, "SELECT * FROM gudang");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $produk_id = (int)$_POST['produk_id'];
    $gudang_id = (int)$_POST['gudang_id'];
    $jumlah = (int)$_POST['jumlah'];
    $tujuan = escape($conn, $_POST['tujuan_peminjaman']);
    
    $no_pengajuan = 'PJM-' . date('Ymd') . '-' . rand(1000, 9999);
    
    $sql = "INSERT INTO pengajuan_peminjaman (no_pengajuan, user_id, produk_id, gudang_id, jumlah, tujuan_peminjaman, status) 
            VALUES ('$no_pengajuan', {$_SESSION['user_id']}, $produk_id, $gudang_id, $jumlah, '$tujuan', 'pending')";
    
    if ($conn->query($sql)) {
        header("Location: dashboard.php?success=Pengajuan berhasil dibuat");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Sistem Manajemen Inventaris</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        body { background: linear-gradient(to bottom right, #0f172a, #1e293b); }
        .glass { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); border-radius: 16px; }
        .card { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); padding: 24px; border-radius: 16px; margin-bottom: 24px; }
        .topbar { position: fixed; top: 0; left: 0; right: 0; height: 64px; background: rgba(15,23,42,0.4); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.1); padding: 0 24px; display: flex; align-items: center; justify-content: space-between; z-index: 30; }
        .input-base { width: 100%; padding: 10px 16px; border-radius: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; }
        .input-base::placeholder { color: rgba(255,255,255,0.5); }
        .input-base:focus { outline: none; box-shadow: 0 0 0 2px rgba(59,130,246,0.5); }
        .label-base { display: block; font-size: 14px; font-weight: 600; color: rgba(255,255,255,0.8); margin-bottom: 8px; }
        .btn { padding: 10px 16px; border-radius: 12px; font-weight: 600; transition: all 0.3s; border: none; cursor: pointer; }
        .btn-primary { background: #3B82F6; color: white; } .btn-primary:hover { background: #2563EB; }
        .badge { display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; border: 1px solid; }
        .badge-pending { background: rgba(245,158,11,0.2); color: #fbbf24; border-color: rgba(245,158,11,0.3); }
        .badge-success { background: rgba(34,197,94,0.2); color: #86efac; border-color: rgba(34,197,94,0.3); }
        .badge-danger { background: rgba(239,68,68,0.2); color: #fca5a5; border-color: rgba(239,68,68,0.3); }
        .text-white { color: white; }
        .text-white\/70 { color: rgba(255,255,255,0.7); }
    </style>
</head>
<body>
    <!-- Topbar -->
    <div class="topbar">
        <div class="flex items-center gap-3">
            <h1 class="text-white font-bold">Sistem Inventaris</h1>
        </div>
        <div class="flex items-center gap-4">
            <button onclick="toggleDarkMode()" class="text-white/70 hover:text-white">🌙</button>
            <div class="text-white/70 text-sm"><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></div>
            <a href="../../auth/logout.php" class="text-white/70 hover:text-white text-sm">🔒 Logout</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="pt-24 px-4 pb-8">
        <div class="max-w-4xl mx-auto">
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-white mb-2">Dashboard User</h1>
                <p class="text-white/70">Selamat datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>! 👋</p>
            </div>

            <div id="alert-container"></div>
            <?php if (isset($_GET['success'])): ?>
                <script>showAlert('<?php echo htmlspecialchars($_GET['success']); ?>', 'success');</script>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Form Pengajuan -->
                <div class="card lg:col-span-1">
                    <h2 class="text-xl font-bold text-white mb-4">📋 Ajukan Peminjaman</h2>
                    <form method="POST">
                        <div class="mb-4">
                            <label class="label-base">Produk *</label>
                            <select name="produk_id" class="input-base" required>
                                <option value="">-- Pilih Produk --</option>
                                <?php foreach ($produk as $p): ?>
                                    <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nama_produk']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="label-base">Gudang *</label>
                            <select name="gudang_id" class="input-base" required>
                                <option value="">-- Pilih Gudang --</option>
                                <?php foreach ($gudang as $g): ?>
                                    <option value="<?php echo $g['id']; ?>"><?php echo htmlspecialchars($g['nama_gudang']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="label-base">Jumlah *</label>
                            <input type="number" name="jumlah" class="input-base" required min="1">
                        </div>

                        <div class="mb-6">
                            <label class="label-base">Tujuan Peminjaman</label>
                            <textarea name="tujuan_peminjaman" class="input-base h-20" placeholder="Untuk apa peminjaman ini?"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-full">📤 Ajukan</button>
                    </form>
                </div>

                <!-- History -->
                <div class="card lg:col-span-2">
                    <h2 class="text-xl font-bold text-white mb-4">📝 Riwayat Pengajuan</h2>
                    <div class="space-y-3 max-h-96 overflow-y-auto">
                        <?php if (empty($pengajuan)): ?>
                            <p class="text-white/70 text-sm text-center py-8">Belum ada pengajuan</p>
                        <?php else: ?>
                            <?php foreach ($pengajuan as $p): ?>
                                <div class="glass p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <p class="text-white font-semibold text-sm"><?php echo htmlspecialchars($p['nama_produk']); ?></p>
                                            <p class="text-white/70 text-xs">No: <?php echo htmlspecialchars($p['no_pengajuan']); ?></p>
                                        </div>
                                        <?php 
                                        $badge_class = [
                                            'pending' => 'badge-pending',
                                            'disetujui' => 'badge-success',
                                            'ditolak' => 'badge-danger',
                                            'dikembalikan' => 'badge-success'
                                        ][$p['status']] ?? 'badge-pending';
                                        ?>
                                        <span class="badge <?php echo $badge_class; ?>"><?php echo ucfirst($p['status']); ?></span>
                                    </div>
                                    <p class="text-white/70 text-xs">Gudang: <?php echo htmlspecialchars($p['nama_gudang']); ?> | Jumlah: <?php echo $p['jumlah']; ?> unit</p>
                                    <p class="text-white/50 text-xs mt-2"><?php echo formatTanggal($p['created_at'], 'd M Y H:i'); ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../../../assets/js/main.js"></script>
</body>
</html>