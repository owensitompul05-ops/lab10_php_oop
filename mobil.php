<?php

class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct($warna = "Biru", $merk = "BMW", $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo()
    {
        echo "Merk: " . htmlspecialchars($this->merk, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Warna: " . htmlspecialchars($this->warna, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.');
    }
}

$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Class Mobil</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; max-width: 720px; margin: 32px auto; padding: 0 16px; color: #1e293b; background: #f8fafc; }
        .card { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 16px 20px; margin-bottom: 16px; }
        h2 { color: #0f4c81; margin-top: 0; }
        h3 { margin: 0 0 8px; color: #334155; }
    </style>
</head>
<body>
    <h2>Data Mobil</h2>
    <div class="card">
        <h3>Mobil pertama</h3>
        <?php $mobilA->tampilkanInfo(); ?>
    </div>
    <?php $mobilA->gantiWarna("Merah"); ?>
    <div class="card">
        <h3>Mobil pertama setelah ganti warna</h3>
        <?php $mobilA->tampilkanInfo(); ?>
    </div>
    <div class="card">
        <h3>Mobil kedua (Independen)</h3>
        <?php $mobilB->tampilkanInfo(); ?>
    </div>
</body>
</html>
