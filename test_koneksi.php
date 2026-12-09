<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    $stats = $db->getBarangStats();
    $status = "Koneksi database berhasil (database: latihan1). Total barang: " . (int) $stats["total_produk"];
} catch (RuntimeException $e) {
    $status = "Gagal: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Uji Koneksi Database</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; max-width: 720px; margin: 32px auto; padding: 0 16px; color: #1e293b; background: #f8fafc; }
        .card { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 20px; }
        .ok { color: #166534; background: #dcfce7; padding: 12px; border-radius: 6px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Pengujian Koneksi Database</h2>
        <p class="ok"><?= htmlspecialchars($status, ENT_QUOTES, "UTF-8") ?></p>
    </div>
</body>
</html>
