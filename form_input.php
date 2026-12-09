<?php
require_once __DIR__ . '/class/Form.php';

$submitted = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $hobi = $_POST["hobi"] ?? [];
    if (!is_array($hobi)) {
        $hobi = [];
    }
    $submitted = [
        "nama" => $_POST["nama"] ?? "",
        "email" => $_POST["email"] ?? "",
        "tanggal_lahir" => $_POST["tanggal_lahir"] ?? "",
        "jenis_kelamin" => $_POST["jenis_kelamin"] ?? "",
        "agama" => $_POST["agama"] ?? "",
        "hobi" => $hobi,
        "alamat" => $_POST["alamat"] ?? "",
    ];
}

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], true, $_POST["nama"] ?? "");
$form->addField("email", "Email", "email", [], true, $_POST["email"] ?? "");
$form->addField("pass", "Password", "password", [], true);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], true, $_POST["tanggal_lahir"] ?? "");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], true, $_POST["jenis_kelamin"] ?? "L");
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
], true, $_POST["agama"] ?? "Kristen");
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Traveling" => "Traveling"
], false, $_POST["hobi"] ?? ["Coding"]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], true, $_POST["alamat"] ?? "Bekasi, Jawa Barat");

function e($val) {
    return htmlspecialchars((string) $val, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Input Mahasiswa</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; max-width: 780px; margin: 32px auto; padding: 0 16px; color: #1e293b; background: #f8fafc; }
        .card { background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 20px; margin-bottom: 20px; }
        h2 { color: #0f4c81; margin-top: 0; }
        .form-table { width: 100%; border-collapse: collapse; }
        .form-table th { text-align: left; width: 180px; padding: 8px 12px 8px 0; vertical-align: top; color: #334155; }
        .form-table td { padding: 6px 0; }
        input[type=text], input[type=email], input[type=password], input[type=date], select, textarea { width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        .option-group { display: flex; gap: 14px; flex-wrap: wrap; padding: 4px 0; }
        .btn { background: #0f4c81; color: #fff; border: 0; padding: 9px 18px; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .req { color: #dc2626; }
        .result-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .result-table th, .result-table td { border: 1px solid #e2e8f0; padding: 8px 10px; text-align: left; }
        .result-table th { background: #f1f5f9; width: 180px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Form Input Mahasiswa</h2>
        <?php $form->displayForm(); ?>
    </div>

    <?php if ($submitted !== null): ?>
    <div class="card">
        <h3>Hasil Data POST (Escaped HTML)</h3>
        <table class="result-table">
            <tr><th>Nama Lengkap</th><td><?= e($submitted["nama"]) ?></td></tr>
            <tr><th>Email</th><td><?= e($submitted["email"]) ?></td></tr>
            <tr><th>Tanggal Lahir</th><td><?= e($submitted["tanggal_lahir"]) ?></td></tr>
            <tr><th>Jenis Kelamin</th><td><?= e($submitted["jenis_kelamin"]) ?></td></tr>
            <tr><th>Agama</th><td><?= e($submitted["agama"]) ?></td></tr>
            <tr><th>Hobi</th><td><?= e(implode(", ", $submitted["hobi"])) ?></td></tr>
            <tr><th>Alamat</th><td><?= nl2br(e($submitted["alamat"])) ?></td></tr>
        </table>
    </div>
    <?php endif; ?>
</body>
</html>
