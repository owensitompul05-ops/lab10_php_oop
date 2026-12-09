<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    setFlash("error", "Penghapusan data harus melalui metode POST.");
    header("Location: " . appUrl("barang/index"));
    exit;
}

$id = (int) ($_POST["id"] ?? 0);
if ($id > 0) {
    $db = new Database();
    if ($db->deleteBarang($id)) {
        setFlash("success", "Data barang berhasil dihapus.");
    } else {
        setFlash("error", "Gagal menghapus data barang.");
    }
} else {
    setFlash("error", "ID barang tidak valid.");
}

header("Location: " . appUrl("barang/index"));
exit;
