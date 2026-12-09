<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? "Sistem Inventaris Barang") ?></title>
    <link rel="stylesheet" href="<?= e(appUrl("assets/css/style.css")) ?>">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <div>
            <h1>Sistem Inventaris Barang</h1>
            <p class="subtitle">Margent Ouwen Sitompul • 312510463</p>
        </div>
    </div>
</header>
<div class="layout">
    <?php include __DIR__ . "/sidebar.php"; ?>
    <main class="content">
        <?php $flash = getFlash(); ?>
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash["type"]) ?>">
                <?= e($flash["message"]) ?>
            </div>
        <?php endif; ?>
