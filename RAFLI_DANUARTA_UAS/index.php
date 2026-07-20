<?php
require_once 'config/db.php';

$pageTitle = 'AURUM CINEMA — Reservasi Tiket Bioskop';

// ---- Form Pencarian (berdasarkan judul film) ----
$keyword = trim($_GET['q'] ?? '');

if ($keyword !== '') {
    $stmt = $pdo->prepare("SELECT * FROM films WHERE judul LIKE :kw ORDER BY judul ASC");
    $stmt->execute(['kw' => '%' . $keyword . '%']);
} else {
    $stmt = $pdo->query("SELECT * FROM films ORDER BY created_at DESC");
}
$films = $stmt->fetchAll();

$totalFilm = $pdo->query("SELECT COUNT(*) FROM films")->fetchColumn();

require_once 'includes/header.php';
?>

<!-- ============================= HERO ============================= -->
<section class="hero">
    <div class="container">
        <div class="eyebrow"><i class="bi bi-stars"></i> Cinema Ticketing Experience</div>
        <h1>Nonton favoritmu,<br><em>tanpa antre panjang.</em></h1>
        <p class="lead">Pilih film, tentukan jadwal tayang, dan amankan tiketmu dalam hitungan menit — langsung dari layar kamu.</p>

        <form action="index.php" method="GET" class="search-form">
            <div class="search-pill">
                <i class="bi bi-search"></i>
                <input type="text" name="q" placeholder="Cari judul film…" value="<?= htmlspecialchars($keyword) ?>">
                <button type="submit" class="btn-gold">Cari Film</button>
            </div>
        </form>

        <p class="stat-line">
            <span class="gold-num"><?= $totalFilm ?></span> film sedang tayang minggu ini
        </p>
    </div>
</section>

<!-- ============================= DAFTAR FILM ============================= -->
<section class="container pb-5">
    <div class="section-heading">
        <h2><?= $keyword !== '' ? 'Hasil pencarian "' . htmlspecialchars($keyword) . '"' : 'Sedang Tayang' ?></h2>
        <span><?= count($films) ?> film</span>
    </div>

    <?php if (empty($films)): ?>
        <div class="empty-state">
            <i class="bi bi-film"></i>
            <p class="mb-2">Film "<?= htmlspecialchars($keyword) ?>" tidak ditemukan.</p>
            <a href="index.php" class="btn-outline-gold d-inline-block">Lihat semua film</a>
        </div>
    <?php else: ?>
        <div class="film-grid">
            <?php foreach ($films as $film): ?>
                <div class="film-card">
                    <a href="detail.php?id=<?= $film['id'] ?>" class="text-decoration-none">
                        <div class="poster" style="--accent: <?= htmlspecialchars($film['warna_aksen']) ?>">
                            <span class="poster-glyph"><?= strtoupper(mb_substr($film['judul'], 0, 1)) ?></span>
                            <span class="poster-badge"><?= htmlspecialchars($film['rating_usia']) ?></span>
                        </div>
                    </a>
                    <div class="film-body">
                        <div class="film-title"><?= htmlspecialchars($film['judul']) ?></div>
                        <div class="film-meta">
                            <span class="badge-tag"><?= htmlspecialchars($film['genre']) ?></span>
                            <span><i class="bi bi-clock"></i> <?= (int) $film['durasi'] ?> menit</span>
                        </div>
                        <div class="price-row">
                            <span class="price"><?= formatRupiah($film['harga']) ?></span>
                            <a href="detail.php?id=<?= $film['id'] ?>" class="btn-outline-gold">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>
