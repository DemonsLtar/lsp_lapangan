<?php
session_start();
// ===============================
// AMBIL DATA DARI URL
// ===============================
$id = $_GET['booking'] ?? 0;

// ===============================
// DATA lapangan
// ===============================
$lapangan_data = [
    ["Lapangan Mini Soccer", 350000, "mini_soccer.jpg"],
    ["Lapangan Padel", 160000, "padel.jpg"],
    ["Lapangan Tenis",200000, "tenis.jpg"]
];


$nama_lapangan = $lapangan_data[$id][0];
$harga_sewa=$lapangan_data[$id][1];
$foto=$lapangan_data[$id][2];

$admin = 5000;

// ===============================
// PROSES FORM
// ===============================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama        = $_POST['nama'] ?? '';
    $durasi      = $_POST['durasi'] ?? 0;
    $tanggal_jam = $_POST['tanggal_jam'] ?? '';

    $total = ($harga_sewa * $durasi) + $admin;

    if (isset($_POST['simpan'])) {
        
    // SESSION HISTORY
    $_SESSION['history'][] = [
        'lapangan' => $nama_lapangan,
        'nama'     => $nama,
        'durasi'   => $durasi,
        'tanggal'  => $tanggal_jam,
        'harga'    => $harga_sewa,
        'total'    => $total
    ];

    header("Location: index.php");
    exit;
    }
}



?>

<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Form Transaksi</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body>
        <div class="container mt-5">
            <div class="card">
                <div class="card-header text-center">
                    <h5>Form Transaksi</h5>
                </div>
                    <div class="card-body">
                        
                        <form method="post">
                        <div class="text-center mb-4">
                            <img src="img/<?= $foto ?>" 
                                class="img-fluid rounded"
                                style="max-height:250px; object-fit:cover;">
                            <h4 class="fw-bold mt-3"><?= $nama_lapangan ?></h4>
                            <p>Rp <?=number_format($harga_sewa,0,'.')?></p>
                        </div>
                    
                            <label class="form-label">Nama Pemesan</label><br>
                            <input type="text" name="nama" class="form-control">
                            <br>

                            <label>Durasi (jam)</label>
                            <input type="number" class="form-control" name="durasi" value="<?= $durasi ?>">

                            <label class="form-label">Tanggal dan Jam Sewa</label><br>
                            <input type="datetime-local" name="tanggal_jam" value="<?= $tanggal_jam ?>"><br>

                            <label for="jumlah">Harga Awal:</label>
                            <input type="number" class="form-control mb-3" name="jumlah" placeholder="Jumlah" value="<?= $harga_sewa ?>" readonly>

                            <button class="btn btn-primary mb-3">Hitung</button><br>


                            <label for="hargatotal">Total (termasuk biaya admin):</label>
                            <input type="number" class="form-control mb-3" name="hargatotal" placeholder="Pembayaran" value="<?= $total ?>" readonly>

                            <button type="submit" name="simpan"class="btn btn-success">Simpan</button>

                        </div>
                        </form>
                    </div>
                </div>
            </div>
    </body>
</html>