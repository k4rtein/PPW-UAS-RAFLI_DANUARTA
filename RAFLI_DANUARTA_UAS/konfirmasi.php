<?php
require_once 'config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT r.*, f.judul, f.genre, f.warna_aksen
    FROM reservasi r
    JOIN films f ON f.id = r.film_id
    WHERE r.id = :id
");
$stmt->execute(['id' => $id]);
$data = $stmt->fetch();

if (!$data) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Konfirmasi Reservasi — AURUM CINEMA';
require_once 'includes/header.php';
?>

<section class="container py-5">
    <div class="ticket">
        <div class="ticket-header" style="--accent: <?= htmlspecialchars($data['warna_aksen']) ?>">
            <div class="check-icon"><i class="bi bi-check-lg"></i></div>
            <h2>Reservasi Berhasil!</h2>
            <p>Simpan kode booking di bawah untuk penukaran tiket di loket.</p>
        </div>

        <div class="ticket-divider"></div>

        <div class="ticket-body">
            <div class="row-item"><span>Nama Pemesan</span><span><?= htmlspecialchars($data['nama_pemesan']) ?></span></div>
            <div class="row-item"><span>Film</span><span><?= htmlspecialchars($data['judul']) ?></span></div>
            <div class="row-item"><span>Genre</span><span><?= htmlspecialchars($data['genre']) ?></span></div>
            <div class="row-item"><span>Jadwal Tayang</span><span><?= htmlspecialchars($data['jadwal_tayang']) ?> WIB</span></div>
            <div class="row-item"><span>Jumlah Tiket</span><span><?= (int) $data['jumlah_tiket'] ?> tiket</span></div>
            <div class="row-item"><span>Harga / Tiket</span><span><?= formatRupiah($data['harga_satuan']) ?></span></div>
            <div class="row-item"><span>No. Telepon</span><span><?= htmlspecialchars($data['no_telepon']) ?></span></div>
            <div class="row-item"><span>Email</span><span><?= htmlspecialchars($data['email']) ?></span></div>
            <div class="row-item"><span>Tanggal Reservasi</span><span><?= date('d M Y, H:i', strtotime($data['created_at'])) ?> WIB</span></div>

            <div class="code-box">
                <div class="code"><?= htmlspecialchars($data['kode_booking']) ?></div>
                <small>Kode Booking</small>
            </div>

            <div class="row-item" style="border-top:1px solid var(--border-soft); padding-top:.85rem; font-size:1rem;">
                <span style="color:var(--text)">Total Pembayaran</span>
                <span style="color:var(--gold); font-size:1.2rem;"><?= formatRupiah($data['total_bayar']) ?></span>
            </div>

            <div class="d-flex gap-2 mt-4 no-print">
                <button onclick="window.print()" class="btn-outline-gold flex-fill">
                    <i class="bi bi-printer"></i> Cetak Struk
                </button>
                <a href="index.php" class="btn-gold flex-fill text-center">
                    <i class="bi bi-house"></i> Beranda
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
