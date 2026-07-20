<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// ---- Ambil & bersihkan input ----
$filmId       = filter_input(INPUT_POST, 'film_id', FILTER_VALIDATE_INT);
$namaPemesan  = trim($_POST['nama_pemesan'] ?? '');
$noTelepon    = trim($_POST['no_telepon'] ?? '');
$email        = trim($_POST['email'] ?? '');
$jadwal       = trim($_POST['jadwal_tayang'] ?? '');
$jumlahTiket  = filter_input(INPUT_POST, 'jumlah_tiket', FILTER_VALIDATE_INT);

// ---- Validasi dasar ----
if (!$filmId || $namaPemesan === '' || $noTelepon === '' || $email === '' || $jadwal === '' || !$jumlahTiket || $jumlahTiket < 1) {
    die('Data yang dikirim tidak lengkap atau tidak valid. <a href="javascript:history.back()">Kembali</a>');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Format email tidak valid. <a href="javascript:history.back()">Kembali</a>');
}

// ---- Ambil harga film LANGSUNG dari database (tidak percaya input client) ----
$stmt = $pdo->prepare("SELECT * FROM films WHERE id = :id");
$stmt->execute(['id' => $filmId]);
$film = $stmt->fetch();

if (!$film) {
    die('Film tidak ditemukan.');
}

$hargaSatuan = (float) $film['harga'];
$totalBayar  = $hargaSatuan * $jumlahTiket;

// ---- Generate kode booking unik ----
$kodeBooking = 'AC-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));

// ---- Simpan ke database ----
$insert = $pdo->prepare("
    INSERT INTO reservasi (kode_booking, film_id, nama_pemesan, no_telepon, email, jadwal_tayang, jumlah_tiket, harga_satuan, total_bayar)
    VALUES (:kode_booking, :film_id, :nama_pemesan, :no_telepon, :email, :jadwal_tayang, :jumlah_tiket, :harga_satuan, :total_bayar)
");

$insert->execute([
    'kode_booking'  => $kodeBooking,
    'film_id'       => $filmId,
    'nama_pemesan'  => $namaPemesan,
    'no_telepon'    => $noTelepon,
    'email'         => $email,
    'jadwal_tayang' => $jadwal,
    'jumlah_tiket'  => $jumlahTiket,
    'harga_satuan'  => $hargaSatuan,
    'total_bayar'   => $totalBayar,
]);

$reservasiId = $pdo->lastInsertId();

header('Location: konfirmasi.php?id=' . $reservasiId);
exit;
