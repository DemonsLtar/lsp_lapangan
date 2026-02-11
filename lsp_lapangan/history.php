<?php
session_start();
$history = $_SESSION['history'] ?? [];
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>History Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3 class="text-center mb-4">History Booking Lapangan</h3>

    <?php if (empty($history)) { ?>
        <div class="alert alert-warning text-center">
            Belum ada transaksi
        </div>
    <?php } else { ?>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Lapangan</th>
                    <th>Nama Pemesan</th>
                    <th>Durasi (Jam)</th>
                    <th>Tanggal & Jam</th>
                    <th>Total Bayar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($history as $i => $data) { ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= $data['lapangan'] ?></td>
                    <td><?= $data['nama'] ?></td>
                    <td><?= $data['durasi'] ?></td>
                    <td><?= $data['tanggal'] ?></td>
                    <td>Rp <?= number_format($data['total'],0,'.') ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>

    <a href="index.php" class="btn btn-primary mt-3">Kembali</a>
</div>

</body>
</html>
