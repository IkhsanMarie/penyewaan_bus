<?php
require_once '../includes/check_auth.php';
require_once '../config/koneksi.php';

$message = '';
$error = '';

// Proses tambah sewa
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pelanggan_id = escape($_POST['pelanggan_id']);
    $kendaraan_id = escape($_POST['kendaraan_id']);
    $tanggal_sewa = escape($_POST['tanggal_sewa']);
    $tanggal_kembali_estimasi = escape($_POST['tanggal_kembali_estimasi']);
    $kondisi_sewa = escape($_POST['kondisi_sewa']);
    
    // Generate nomor transaksi
    $nomor_transaksi = 'TRX-' . date('YmdHis') . '-' . rand(100, 999);
    
    // Hitung durasi sewa
    $date1 = new DateTime($tanggal_sewa);
    $date2 = new DateTime($tanggal_kembali_estimasi);
    $durasi = $date2->diff($date1)->days + 1;
    
    // Ambil harga kendaraan
    $harga_query = mysqli_query($koneksi, "SELECT harga_sewa_hari FROM kendaraan WHERE id='$kendaraan_id'");
    $harga_row = mysqli_fetch_assoc($harga_query);
    $harga_total = $harga_row['harga_sewa_hari'] * $durasi;
    
    $query = "INSERT INTO transaksi_sewa (nomor_transaksi, pelanggan_id, kendaraan_id, tanggal_sewa, durasi_sewa, harga_total, kondisi_sewa) 
              VALUES ('$nomor_transaksi', '$pelanggan_id', '$kendaraan_id', '$tanggal_sewa', '$durasi', '$harga_total', '$kondisi_sewa')";
    
    if (mysqli_query($koneksi, $query)) {
        // Update status kendaraan
        mysqli_query($koneksi, "UPDATE kendaraan SET status='sedang_disewa' WHERE id='$kendaraan_id'");
        
        // Catat perubahan stok
        mysqli_query($koneksi, "INSERT INTO stok_kendaraan (kendaraan_id, tipe_perubahan, keterangan) 
                               VALUES ('$kendaraan_id', 'sewa', 'Kendaraan disewakan')");
        
        $message = "✓ Penyewaan berhasil dibuat! No. Transaksi: $nomor_transaksi";
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penyewaan - Sewa Kendaraan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <h1>Ikhsan Tour And Traveling</h1>
        <div class="navbar-right">
            <span>Welcome, <strong><?php echo $_SESSION['nama']; ?></strong></span>
            <a href="../config/logout.php">Logout</a>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="sidebar">
        <ul>
            <li><a href="index.php">📊 Dashboard</a></li>
            <li><a href="kendaraan.php">🚌 Data Bus</a></li>
            <li><a href="pelanggan.php">👥 Data Pelanggan</a></li>
            <li><a href="sewa.php" class="active">📋 Penyewaan</a></li>
            <li><a href="pengembalian.php">↩️ Pengembalian</a></li>
            <li><a href="denda.php">💰 Denda</a></li>
            <li><a href="laporan.php">📑 Laporan</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <h2>📋 Penyewaan Kendaraan</h2>
            
            <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <h3>Buat Penyewaan Baru</h3>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Pelanggan *</label>
                        <select name="pelanggan_id" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php
                            $result = mysqli_query($koneksi, "SELECT id, nama FROM pelanggan WHERE status='aktif' ORDER BY nama");
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<option value='{$row['id']}'>{$row['nama']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kendaraan *</label>
                        <select name="kendaraan_id" required>
                            <option value="">-- Pilih Kendaraan --</option>
                            <?php
                            $result = mysqli_query($koneksi, "SELECT id, nomor_plat, jenis, harga_sewa_hari FROM kendaraan WHERE status='tersedia' ORDER BY nomor_plat");
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<option value='{$row['id']}'>{$row['nomor_plat']} - {$row['jenis']} (Rp " . number_format($row['harga_sewa_hari'], 0, ',', '.') . "/hari)</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Sewa *</label>
                        <input type="date" name="tanggal_sewa" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Kembali Estimasi *</label>
                        <input type="date" name="tanggal_kembali_estimasi" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Kondisi Kendaraan Saat Sewa</label>
                    <textarea name="kondisi_sewa" placeholder="Cth: Cat mengkilap, Ban bagus, Oli penuh, dll"></textarea>
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn btn-success">✓ Buat Penyewaan</button>
                </div>
            </form>

            <h3 style="margin-top:50px;">📋 Daftar Penyewaan Aktif</h3>
            <table>
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Kendaraan</th>
                        <th>Tanggal Sewa</th>
                        <th>Durasi</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT ts.*, p.nama as nama_pelanggan, k.nomor_plat 
                              FROM transaksi_sewa ts
                              JOIN pelanggan p ON ts.pelanggan_id = p.id
                              JOIN kendaraan k ON ts.kendaraan_id = k.id
                              WHERE ts.status_sewa = 'aktif'
                              ORDER BY ts.created_at DESC";
                    $result = mysqli_query($koneksi, $query);
                    
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <tr>
                                <td><?php echo $row['nomor_transaksi']; ?></td>
                                <td><?php echo $row['nama_pelanggan']; ?></td>
                                <td><?php echo $row['nomor_plat']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['tanggal_sewa'])); ?></td>
                                <td><?php echo $row['durasi_sewa']; ?> hari</td>
                                <td>Rp <?php echo number_format($row['harga_total'], 0, ',', '.'); ?></td>
                                <td><span class="badge badge-warning">Aktif</span></td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align:center;'>Tidak ada penyewaan aktif</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
