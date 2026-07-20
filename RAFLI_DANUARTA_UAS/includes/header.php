<?php
// $active dipakai untuk highlight nav aktif (opsional), $pageTitle untuk <title>
$pageTitle = $pageTitle ?? 'AURUM CINEMA';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom Style -->
    <link rel="stylesheet" href="/RAFLI_DANUARTA_UAS/assets/css/style.css">
</head>
<body>

<nav class="navbar-aurum">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="index.php" class="brand">
            <span class="dot">&#9679;</span> AURUM <span style="color:var(--gold)">CINEMA</span>
        </a>
        <div class="d-flex align-items-center gap-2">
            <a href="index.php" class="nav-link-custom">
                <i class="bi bi-house"></i> Beranda
            </a>
        </div>
    </div>
</nav>
