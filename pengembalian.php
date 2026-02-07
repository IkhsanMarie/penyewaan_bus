<?php
require_once '../includes/check_auth.php';
require_once '../config/koneksi.php';

$message = '';
$error = '';

// Proses pengembalian
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $transaksi_id = escape($_POST['transaksi_id']);
    $tanggal_kembali = escape($_POST['tanggal_kembali']);
    $kondisi_kembali = escape($_POST['kondisi_kembali']);
    $denda_manual = isset($_POST['denda_manual']) ? escape($_POST['denda_manual']) : 0;
    
    // Ambil data transaksi
    $transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM transaksi_sewa WHERE id='$transaksi_id'"));
    
    // Hitung denda keterlambatan
    $tanggal_kembali_estimasi = $transaksi['tanggal_sewa'];
    $date1 = new DateTime($tanggal_kembali_estimasi);
    $date1->add(new DateInterval('P' . $transaksi['durasi_sewa'] . 'D'));
    $date2 = new DateTime($tanggal_kembali);
    
    $hari_telat = 0;
    if ($date2 > $date1) {
        $hari_telat = $date2->diff($date1)->days;
    }
    
    $denda_telat = $hari_telat * 100000; // Denda per hari
    $denda_total = $denda_telat + $denda_manual;
    
    // Update transaksi
    $query = "UPDATE transaksi_sewa SET tanggal_kembali='$tanggal_kembali', kondisi_kembali='$kondisi_kembali', 
              denda_total='$denda_total', status_sewa='selesai' WHERE id='$transaksi_id'";
    
    if (mysqli_query($koneksi, $query)) {
        // Update status kendaraan
        mysqli_query($koneksi, "UPDATE kendaraan SET status='tersedia' WHERE id='{$transaksi['kendaraan_id']}'");
        
        // Catat perubahan stok
        mysqli_query($koneksi, "INSERT INTO stok_kendaraan (kendaraan_id, transaksi_sewa_id, tipe_perubahan, keterangan) 
                               VALUES ('{$transaksi['kendaraan_id']}', '$transaksi_id', 'kembali', 'Kendaraan dikembalikan')");
        
        // Simpan denda jika ada
        if ($denda_total > 0) {
            if ($denda_telat > 0) {
                mysqli_query($koneksi, "INSERT INTO denda (transaksi_id, tipe_denda, jumlah_denda, keterangan) 
                                       VALUES ('$transaksi_id', 'Keterlambatan', '$denda_telat', '$hari_telat hari terlambat')");
            }
            if ($denda_manual > 0) {
                mysqli_query($koneksi, "INSERT INTO denda (transaksi_id, tipe_denda, jumlah_denda, keterangan) 
                                       VALUES ('$transaksi_id', 'Kerusakan/Lainnya', '$denda_manual', 'Denda manual')");
            }
        }
        
        $message = "✓ Pengembalian berhasil! Denda Total: Rp " . number_format($denda_total, 0, ',', '.');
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
    <title>Pengembalian - Sewa Kendaraan</title>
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
            <li><a href="sewa.php">📋 Penyewaan</a></li>
            <li><a href="pengembalian.php" class="active">↩️ Pengembalian</a></li>
            <li><a href="denda.php">💰 Denda</a></li>
            <li><a href="laporan.php">📑 Laporan</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <h2>↩️ Pengembalian Kendaraan</h2>
            
            <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <h3>Proses Pengembalian</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Pilih Transaksi Sewa yang Dikembalikan *</label>
                    <select name="transaksi_id" id="transaksi_id" required onchange="tampilkanDetail()">
                        <option value="">-- Pilih Transaksi --</option>
                        <?php
                        $result = mysqli_query($koneksi, "SELECT ts.*, p.nama as nama_pelanggan, k.nomor_plat, k.jenis
                                                         FROM transaksi_sewa ts
                                                         JOIN pelanggan p ON ts.pelanggan_id = p.id
                                                         JOIN kendaraan k ON ts.kendaraan_id = k.id
                                                         WHERE ts.status_sewa = 'aktif'
                                                         ORDER BY ts.created_at DESC");
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<option value='{$row['id']}' data-detail='" . json_encode($row) . "'>{$row['nomor_transaksi']} - {$row['nama_pelanggan']} ({$row['nomor_plat']})</option>";
                        }
                        ?>
                    </select>
                </div>

                <div id="detail-section" style="display:none; margin-top:20px; padding:15px; background-color:#f9f9f9; border-radius:5px;">
                    <h4>Detail Transaksi</h4>
                    <table style="width:100%; font-size:14px;">
                        <tr>
                            <td style="padding:5px;"><strong>Durasi Sewa:</strong></td>
                            <td id="durasi-sewa" style="padding:5px;"></td>
                        </tr>
                        <tr>
                            <td style="padding:5px;"><strong>Harga Total:</strong></td>
                            <td id="harga-total" style="padding:5px;"></td>
                        </tr>
                        <tr>
                            <td style="padding:5px;"><strong>Kondisi Saat Sewa:</strong></td>
                            <td id="kondisi-sewa" style="padding:5px;"></td>
                        </tr>
                    </table>
                </div>

                <div class="form-row" style="margin-top:20px;">
                    <div class="form-group">
                        <label>Tanggal Pengembalian *</label>
                        <input type="date" name="tanggal_kembali" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Denda Kerusakan/Lainnya (Rp)</label>
                        <input type="number" name="denda_manual" value="0" min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label>Kondisi Kendaraan Saat Dikembalikan</label>
                    <textarea name="kondisi_kembali" placeholder="Cth: Cat baret, Ban kempes, Oli berkurang, dll"></textarea>
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn btn-success">✓ Proses Pengembalian</button>
                </div>
            </form>

            <h3 style="margin-top:50px;">📋 Riwayat Pengembalian</h3>
            <table>
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Kendaraan</th>
                        <th>Tanggal Kembali</th>
                        <th>Denda</th>
                        <th>Status Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT ts.*, p.nama as nama_pelanggan, k.nomor_plat 
                              FROM transaksi_sewa ts
                              JOIN pelanggan p ON ts.pelanggan_id = p.id
                              JOIN kendaraan k ON ts.kendaraan_id = k.id
                              WHERE ts.status_sewa = 'selesai'
                              ORDER BY ts.tanggal_kembali DESC LIMIT 20";
                    $result = mysqli_query($koneksi, $query);
                    
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $status_pembayaran = $row['denda_total'] > 0 && $row['status_pembayaran'] == 'belum_bayar' ? 'badge-danger' : 'badge-success';
                            ?>
                            <tr>
                                <td><?php echo $row['nomor_transaksi']; ?></td>
                                <td><?php echo $row['nama_pelanggan']; ?></td>
                                <td><?php echo $row['nomor_plat']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['tanggal_kembali'])); ?></td>
                                <td>Rp <?php echo number_format($row['denda_total'], 0, ',', '.'); ?></td>
                                <td><span class="badge <?php echo $status_pembayaran; ?>"><?php echo $row['denda_total'] > 0 && $row['status_pembayaran'] == 'belum_bayar' ? 'Belum Lunas' : 'Lunas'; ?></span></td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center;'>Belum ada riwayat pengembalian</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <script>
    function tampilkanDetail() {
        const select = document.getElementById('transaksi_id');
        const selectedOption = select.options[select.selectedIndex];
        
        if (selectedOption.value) {
            const data = JSON.parse(selectedOption.dataset.detail);
            document.getElementById('durasi-sewa').textContent = data.durasi_sewa + ' hari';
            document.getElementById('harga-total').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.harga_total);
            document.getElementById('kondisi-sewa').textContent = data.kondisi_sewa || '-';
            document.getElementById('detail-section').style.display = 'block';
        } else {
            document.getElementById('detail-section').style.display = 'none';
        }
    }
    </script>
</body>
</html>
