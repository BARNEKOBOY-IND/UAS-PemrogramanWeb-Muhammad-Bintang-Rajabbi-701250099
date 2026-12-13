<?php
require_once 'keuanganpribadi.php';
session_start();

if (!isset($_SESSION['keuangan']) || !($_SESSION['keuangan'] instanceof keuanganpribadi)) {
    $_SESSION['keuangan'] = new keuanganpribadi(100000);
}

$keuangan = $_SESSION['keuangan'];
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keterangan = $_POST['keterangan'] ?? '';
    $jumlah = $_POST['jumlah'] ?? 0;
    $jenis = $_POST['jenis'] ?? '';

    if ($keuangan->tambahtransaksi($keterangan, $jumlah, $jenis)) {
        $_SESSION['keuangan'] = $keuangan;
        $pesan = 'tansaksi berhasil disimpan.';
    }else {
        $pesan = 'input tidak valid. pastikan keterangan terisi dan nominal lebih dari 0.';
    }
}

$saldosekarang = $keuangan->getsaldo();
$statuskeuangan = $keuangan->cekstatus();
$total = $keuangan->gettransaksi();
$riwayat = $keuangan -> gettransaksi();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Keuangan Pribadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <h3 class="mb-3">Sistem Manajemen Keuangan Pribadi</h3>
        <?php if ($pesan !== ''): ?>
            <div class ="alert alert-info"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <small>Saldo Saat Ini</small>
                        <h5>Rp <?= number_format($saldosekarang, 0, ',', '.') ?></h5>
                        <span class="badge <?= $saldosekarang >= 0 ? 'bg-success' : 'bg-danger' ?> "><?= htmlspecialchars($statuskeuangan, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <small>Total Pemasukan</small>
                        <h5 class="text-success">Rp 0</h5>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <small>Total Pengeluaran</small>
                        <h5 class="text-danger">Rp 0</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Tambah Transaksi</div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <input type="text" class="form-control" id="keterangan" name="keterangan" placeholder="Contoh: Makan siang / Uang saku" required>
                        </div>

                        <div class="col-md-4">
                            <label for="jumlah" class="form-label">Jumlah (Rp)</label>
                            <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" step="any" placeholder="Contoh: 25000" required>
                        </div>

                        <div class="col-md-3">
                            <label for="jenis" class="form-label">Jenis Transaksi</label>
                            <select class="form-select" id="jenis" name="jenis" required>
                                <option value="masuk">Pemasukan</option>
                                <option value="keluar">Pengeluaran</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-