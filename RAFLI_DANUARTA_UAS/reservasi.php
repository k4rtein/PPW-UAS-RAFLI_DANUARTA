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

$pageTitle = 'Reservasi Tiket — ' . $film['judul'];
$jadwalArr = array_map('trim', explode(',', $film['jadwal_tayang']));

require_once 'includes/header.php';
?>

<section class="container py-5">
    <div class="breadcrumb-custom">
        <a href="index.php">Beranda</a> <i class="bi bi-chevron-right" style="font-size:.65rem"></i>
        <a href="detail.php?id=<?= $film['id'] ?>"><?= htmlspecialchars($film['judul']) ?></a>
        <i class="bi bi-chevron-right" style="font-size:.65rem"></i> Reservasi
    </div>

    <div class="row g-4 g-lg-5">
        <!-- Form -->
        <div class="col-lg-7">
            <div class="form-card">
                <h2 class="mb-1" style="font-size: 1.5rem;">Formulir Reservasi</h2>
                <p style="color: var(--text-dim); font-size: .9rem; margin-bottom: 2rem;">
                    Lengkapi data berikut untuk memesan tiket <strong style="color: var(--text)"><?= htmlspecialchars($film['judul']) ?></strong>.
                </p>

                <form action="proses_reservasi.php" method="POST" id="formReservasi">
                    <input type="hidden" name="film_id" value="<?= $film['id'] ?>">
                    <input type="hidden" name="harga_satuan" value="<?= $film['harga'] ?>">

                    <div class="mb-3">
                        <label class="form-label-custom">Nama Pemesan</label>
                        <input type="text" name="nama_pemesan" class="form-control-custom" placeholder="Nama lengkap sesuai identitas" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label-custom">Nomor Telepon</label>
                            <input type="tel" name="no_telepon" class="form-control-custom" placeholder="08xxxxxxxxxx" pattern="[0-9]{9,15}" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label-custom">Email</label>
                            <input type="email" name="email" class="form-control-custom" placeholder="nama@email.com" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-custom">Judul Film</label>
                        <input type="text" class="form-control-custom" value="<?= htmlspecialchars($film['judul']) ?>" disabled>
                    </div>

                    <div class="row g-3 mb-1">
                        <div class="col-sm-6">
                            <label class="form-label-custom">Jadwal Tayang</label>
                            <select name="jadwal_tayang" id="jadwalTayang" class="form-control-custom" required>
                                <?php foreach ($jadwalArr as $jam): ?>
                                    <option value="<?= htmlspecialchars($jam) ?>"><?= htmlspecialchars($jam) ?> WIB</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label-custom">Jumlah Tiket</label>
                            <input type="number" name="jumlah_tiket" id="jumlahTiket" class="form-control-custom" value="1" min="1" max="10" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-gold w-100 mt-4 py-2">
                        <i class="bi bi-lock"></i> Konfirmasi Pemesanan
                    </button>
                </form>
            </div>
        </div>

        <!-- Ringkasan -->
        <div class="col-lg-5">
            <div class="summary-box">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="poster" style="--accent:<?= htmlspecialchars($film['warna_aksen']) ?>; width:52px; height:78px; border-radius:8px; padding:0; flex-shrink:0;">
                        <span class="poster-glyph" style="font-size:1.6rem;"><?= strtoupper(mb_substr($film['judul'],0,1)) ?></span>
                    </div>
                    <div>
                        <div style="font-weight:700; font-size:.95rem; line-height:1.2;"><?= htmlspecialchars($film['judul']) ?></div>
                        <div style="color:var(--text-faint); font-size:.78rem;"><?= htmlspecialchars($film['genre']) ?></div>
                    </div>
                </div>

                <div class="summary-row">
                    <span>Harga / tiket</span>
                    <span id="ringkasHarga"><?= formatRupiah($film['harga']) ?></span>
                </div>
                <div class="summary-row">
                    <span>Jumlah tiket</span>
                    <span id="ringkasJumlah">1</span>
                </div>
                <div class="summary-row">
                    <span>Jadwal</span>
                    <span id="ringkasJadwal"><?= htmlspecialchars($jadwalArr[0]) ?> WIB</span>
                </div>

                <div class="summary-total">
                    <span style="color:var(--text-dim); font-size:.85rem;">Total Bayar</span>
                    <span class="amount" id="ringkasTotal"><?= formatRupiah($film['harga']) ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<script>
    const hargaSatuan = <?= (float) $film['harga'] ?>;
    const inputJumlah = document.getElementById('jumlahTiket');
    const selectJadwal = document.getElementById('jadwalTayang');

    function formatRupiahJS(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function updateRingkasan() {
        let jumlah = parseInt(inputJumlah.value) || 0;
        if (jumlah < 1) jumlah = 1;
        const total = hargaSatuan * jumlah;

        document.getElementById('ringkasJumlah').textContent = jumlah;
        document.getElementById('ringkasTotal').textContent = formatRupiahJS(total);
        document.getElementById('ringkasJadwal').textContent = selectJadwal.value + ' WIB';
    }

    inputJumlah.addEventListener('input', updateRingkasan);
    selectJadwal.addEventListener('change', updateRingkasan);
</script>
