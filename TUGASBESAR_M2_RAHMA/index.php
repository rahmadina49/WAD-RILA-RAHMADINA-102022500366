<?php
include 'koneksi.php';

// Ambil data voucher dari database
$query = "SELECT * FROM vouchers ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nusacart - Master Voucher & Promo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Nusacart</h1>
        <nav>
            <a href="index.php" class="active">Daftar Voucher</a>
            <a href="tambah-voucher.php">Tambah Voucher</a>
        </nav>
    </header>

    <div class="container">
        <div class="card">
            <h2>Daftar Master Voucher & Promo</h2>
            <p style="margin-bottom: 20px; color: #596273;">Kelola seluruh kode promo dan kriteria belanja pengguna Nusacart.</p>
            
            <a href="tambah-voucher.php" class="btn">+ Tambah Voucher Baru</a>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Voucher</th>
                        <th>Jenis Diskon</th>
                        <th>Nilai Diskon</th>
                        <th>Syarat Min. Belanja</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) { 
                    ?>
                    <tr>
                        <td data-label="No"><?= $no++; ?></td>
                        <td data-label="Kode Voucher"><strong><?= htmlspecialchars($row['kode_voucher']); ?></strong></td>
                        <td data-label="Jenis Diskon">
                            <span class="badge badge-<?= $row['jenis_diskon']; ?>">
                                <?= ucfirst($row['jenis_diskon']); ?>
                            </span>
                        </td>
                        <td data-label="Nilai Diskon">
                            <?= $row['jenis_diskon'] == 'persen' ? $row['nilai_diskon'] . '%' : 'Rp ' . number_format($row['nilai_diskon'], 0, ',', '.'); ?>
                        </td>
                        <td data-label="Syarat Min. Belanja">
                            Rp <?= number_format($row['syarat_min_belanja'], 0, ',', '.'); ?>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else { 
                    ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">Belum ada data voucher.</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p><strong>Identitas Mahasiswa</strong></p>
        <p>Nama: Rahmadina Najwa Hasibuan | NIM: 102022500366</p>
        <p>Kelas: SI4907 | Kelompok: 6</p>
        <p>Modul: Individu D - Modul Voucher & Promo</p>
    </footer>

</body>
</html>