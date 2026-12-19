<?php
require 'config.php'; // harus menyediakan variabel koneksi $conn (mysqli)

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_artist   = (int) $_POST['id_artist'];
    $judul_karya = trim($_POST['judul_karya']);
    $deskripsi   = trim($_POST['deskripsi']);
    $nama_gambar = null;

    if ($id_artist <= 0 || $judul_karya === '') {
        $pesan = 'Artist dan judul karya wajib diisi.';
    } else {
        // Proses unggah gambar (jika ada)
        if (!empty($_FILES['gambar']['name'])) {
            $ekstensi_boleh = ['jpg', 'jpeg', 'png', 'webp'];
            $ekstensi = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));

            if (!in_array($ekstensi, $ekstensi_boleh)) {
                $pesan = 'Format gambar harus JPG, PNG, atau WEBP.';
            } elseif ($_FILES['gambar']['size'] > 2 * 1024 * 1024) {
                $pesan = 'Ukuran gambar maksimal 2 MB.';
            } else {
                $nama_gambar = time() . '_' . uniqid() . '.' . $ekstensi;
                move_uploaded_file(
                    $_FILES['gambar']['tmp_name'],
                    'assets/img/artworks/' . $nama_gambar
                );
            }
        }

        // Simpan ke database
        if ($pesan === '') {
            $stmt = $conn->prepare(
                "INSERT INTO artworks (id_artist, judul_karya, deskripsi, gambar) VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param('isss', $id_artist, $judul_karya, $deskripsi, $nama_gambar);

            if ($stmt->execute()) {
                $pesan = 'Karya berhasil ditambahkan.';
            } else {
                $pesan = 'Gagal menyimpan: ' . $stmt->error;
            }
        }
    }
}

// Ambil daftar artist untuk dropdown
$artists = $conn->query("SELECT id_artist, nama_artist FROM artists ORDER BY nama_artist");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Gacha Astra | Tambah Karya</title>
    <link rel="stylesheet" href="assets/css/adminlte.css">
</head>
<body class="p-4">
    <div class="container" style="max-width: 600px;">
        <h3>Tambah Karya</h3>

        <?php if ($pesan): ?>
            <div class="alert alert-info"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Artist</label>
                <select name="id_artist" class="form-select" required>
                    <option value="">-- Pilih artist --</option>
                    <?php while ($a = $artists->fetch_assoc()): ?>
                        <option value="<?= $a['id_artist'] ?>">
                            <?= htmlspecialchars($a['nama_artist']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Judul Karya</label>
                <input type="text" name="judul_karya" class="form-control" maxlength="100" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar</label>
                <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</body>
</html>