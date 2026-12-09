<?php $current = $activeRoute ?? ""; ?>
<aside class="sidebar">
    <nav>
        <div class="nav-section">Menu</div>
        <a href="<?= e(appUrl("barang/index")) ?>" class="<?= $current === "barang/index" ? "active" : "" ?>">Daftar Barang</a>
        <a href="<?= e(appUrl("barang/tambah")) ?>" class="<?= $current === "barang/tambah" ? "active" : "" ?>">Tambah Barang</a>
    </nav>
</aside>
