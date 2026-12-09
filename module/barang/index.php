<?php
$pageTitle = "Daftar Barang";
$db = new Database();
$rows = $db->getAllBarang();
?>
<div class="card">
    <div class="card-header">
        <div>
            <h2>Daftar Barang</h2>
            <p class="muted">Daftar inventaris barang pada database.</p>
        </div>
        <a href="<?= e(appUrl("barang/tambah")) ?>" class="btn btn-primary">+ Tambah Barang</a>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga Jual</th>
                <th>Harga Beli</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($rows) > 0): ?>
                <?php foreach ($rows as $row): ?>
                    <?php
                    $gambar = $row["gambar"] ?? "";
                    $imgPath = __DIR__ . "/../../assets/images/" . basename($gambar);
                    ?>
                    <tr>
                        <td>
                            <?php if ($gambar !== "" && file_exists($imgPath)): ?>
                                <img src="<?= e(appUrl("assets/images/" . basename($gambar))) ?>" alt="<?= e($row["nama"]) ?>" class="thumb">
                            <?php else: ?>
                                <span class="muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= e($row["nama"]) ?></strong></td>
                        <td><span class="tag"><?= e($row["kategori"]) ?></span></td>
                        <td><?= e(formatRupiah($row["harga_jual"])) ?></td>
                        <td><?= e(formatRupiah($row["harga_beli"])) ?></td>
                        <td><?= (int) $row["stok"] ?></td>
                        <td>
                            <div class="actions">
                                <a href="<?= e(appUrl("barang/ubah?id=" . (int) $row["id_barang"])) ?>" class="btn btn-sm btn-edit">Ubah</a>
                                <form method="post" action="<?= e(appUrl("barang/hapus")) ?>" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus data barang ini?');">
                                    <input type="hidden" name="id" value="<?= (int) $row["id_barang"] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="muted">Belum ada data barang.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
