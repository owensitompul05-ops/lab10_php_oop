<?php

class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok = 0)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = (float) $harga;
        $this->stok = (int) $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) {
            $this->harga = (float) $hargaBaru;
        }
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) {
            $this->stok += (int) $jumlah;
        }
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Nama Produk: " . htmlspecialchars($this->nama, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . $this->stok . " unit";
    }
}

$produk1 = new Produk("BRG-001", "HP Samsung Android", 2400000, 5);
$produk2 = new Produk("BRG-002", "TV Samsung Smart 43 Inch", 4500000, 3);
$produk1->ubahHarga(2350000);
$produk1->tambahStok(4);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Class Produk</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; max-width: 720px; margin: 32px auto; padding: 0 16px; color: #1e293b; background: #f8fafc; }
        .card { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 16px 20px; margin-bottom: 16px; }
        h2 { color: #0f4c81; }
    </style>
</head>
<body>
    <h2>Data Produk</h2>
    <div class="card">
        <h3>Produk 1 (Setelah ubahHarga &amp; tambahStok)</h3>
        <?php $produk1->tampilkanInfo(); ?>
    </div>
    <div class="card">
        <h3>Produk 2</h3>
        <?php $produk2->tampilkanInfo(); ?>
    </div>
</body>
</html>
