<?php
include 'koneksi.php';

$pesan = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode   = mysqli_real_escape_string($koneksi, $_POST['kode']);
    $jenis  = mysqli_real_escape_string($koneksi, $_POST['jenis']);
    $nilai  = mysqli_real_escape_string($koneksi, $_POST['nilai']);
    $syarat = mysqli_real_escape_string($koneksi, $_POST['syarat']);

    $query = "INSERT INTO vouchers (kode_voucher, jenis_diskon, nilai_diskon, syarat_min_belanja) 
              VALUES ('$kode', '$jenis', '$nilai', '$syarat')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
        exit();
    } else {
        $pesan = "Gagal menyimpan voucher: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nusacart - Form Tambah Voucher</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Nusacart</h1>
        <nav>
            <a href="index.php">Daftar Voucher</a>
            <a href="tambah-voucher.php" class="active">Tambah Voucher</a>
        </nav>
    </header>

    <div class="container">
        <div class="card">
            <h2>Form Input Voucher Baru</h2>
            
            <?php if ($pesan != ''): ?>
                <p style="color: red;"><?= $pesan; ?></p>
            <?php endif; ?>

            <form action="tambah-voucher.php" method="POST">
                <div class="form-group">
                    <label for="kode">Kode Voucher</label>
                    <input type="text" id="kode" name="kode" placeholder="Masukkan kode voucher" required>
                </div>

                <div class="form-group">
                    <label for="jenis">Jenis Diskon</label>
                    <select id="jenis" name="jenis" required>
                        <option value="">-- Pilih Jenis Diskon --</option>
                        <option value="persen">Persen (%)</option>
                        <option value="nominal">Nominal (Rp)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nilai">Nilai Diskon</label>
                    <input type="number" id="nilai" name="nilai" placeholder="Contoh: 10 atau 50000" required>
                </div>

                <div class="form-group">
                    <label for="syarat">Syarat Minimal Belanja (Rp)</label>
                    <input type="number" id="syarat" name="syarat" placeholder="Contoh: 100000" required>
                </div>

                <button type="submit" class="btn">Simpan Voucher</button>
                <a href="index.php" class="btn" style="background-color: #101d3d; color: white; margin-left: 8px;">Batal</a>
            </form>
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