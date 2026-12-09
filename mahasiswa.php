<?php

class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi, ENT_QUOTES, "UTF-8");
    }
}

$mhs1 = new Mahasiswa("312510463", "Margent Ouwen Sitompul", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510464", "Andi Pratama", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510465", "Siti Rahmawati", "Teknik Komputer");

$mhs2->ubahProgramStudi("Bisnis Digital");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Class Mahasiswa</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; max-width: 720px; margin: 32px auto; padding: 0 16px; color: #1e293b; background: #f8fafc; }
        .card { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 16px 20px; margin-bottom: 16px; }
        h2 { color: #0f4c81; }
        h3 { margin: 0 0 8px; color: #334155; }
    </style>
</head>
<body>
    <h2>Data Mahasiswa</h2>
    <div class="card">
        <h3>Mahasiswa 1</h3>
        <?php $mhs1->tampilkanData(); ?>
    </div>
    <div class="card">
        <h3>Mahasiswa 2 (Setelah ubahProgramStudi)</h3>
        <?php $mhs2->tampilkanData(); ?>
    </div>
    <div class="card">
        <h3>Mahasiswa 3</h3>
        <?php $mhs3->tampilkanData(); ?>
    </div>
</body>
</html>
