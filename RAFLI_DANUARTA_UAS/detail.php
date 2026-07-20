<?php
require_once 'config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM films WHERE id = :id");
$stmt->execute(['id' => $id]);
$film = $stmt->fetch();

if (!$film) {
    header('Location: index.php');
    exit;
}

$pageTitle = $film['judul'] . ' — AURUM CINEMA';
$jadwalArr = array_map('trim', explode(',', $film['jadwal_tayang']));

require_once 'includes/header.php';
?>

<section class="container py-5">
    <div class="breadcrumb-custom">
        <a href="index.php">Beranda</a> <i class="bi bi-chevron-right" style="font-size:.65rem"></i> <?= htmlspecialchars($film['judul']) ?>
    </div>

    <div class="row g-4 g-lg-5">
        <!-- Poster -->
        <div class="col-lg-4">
            <div class="detail-poster" style="--accent: <?= htmlspecialchars($film['warna_aksen']) ?>">
                <span class="poster-glyph"><?= strtoupper(mb_substr($film['judul'], 0, 1)) ?></span>
            </div>
        </div>

        <!-- Info -->
        <div class="col-lg-8">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge-tag"><?= htmlspecialchars($film['genre']) ?></span>
                <span class="poster-badge" style="position:static; color: var(--text-dim); border-color: var(--border);"><?= htmlspecialchars($film['rating_usia']) ?></span>
            </div>

            <h1 class="mb-3" style="font-size: clamp(1.8rem, 3.5vw, 2.6rem);"><?= htmlspecialchars($film['judul']) ?></h1>

            <p class="lead" style="color: var(--text-dim); font-size: 1rem; max-width: 640px;">
                <?= nl2br(htmlspecialchars($film['deskripsi'])) ?>
            </p>

            <ul class="info-list" style="max-width: 480px;">
                <li><span>Sutradara</span><span><?= htmlspecialchars($film['sutradara']) ?></span></li>
                <li><span>Durasi</span><span><?= (int) $film['durasi'] ?> menit</span></li>
                <li><span>Tahun Rilis</span><span><?= (int) $film['tahun'] ?></span></li>
                <li><span>Harga Tiket</span><span><?= formatRupiah($film['harga']) ?> / tiket</span></li>
            </ul>

            <h4 style="font-size: 1.05rem; margin-bottom: .75rem;">Jadwal Tayang Hari Ini</h4>
            <div class="schedule-badges">
                <?php foreach ($jadwalArr as $jam): ?>
                    <span class="schedule-badge"><i class="bi bi-clock" style="color:var(--gold)"></i> <?= htmlspecialchars($jam) ?></span>
                <?php endforeach; ?>
            </div>

            <a href="reservasi.php?id=<?= $film['id'] ?>" class="btn-gold d-inline-block mt-3">
                <i class="bi bi-ticket-perforated"></i> Pesan Tiket Sekarang
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
