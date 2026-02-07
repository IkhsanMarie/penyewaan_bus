<?php
require_once '../includes/check_auth.php';
require_once '../config/koneksi.php';

$message = '';
$error = '';

// Proses pembayaran denda
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'bayar') {
        $transaksi_id = escape($_POST['transaksi_id']);
        
        $query = "UPDATE transaksi_sewa SET status_pembayaran='lunas' WHERE id='$transaksi_id'";
        
        if (mysqli_query($koneksi, $query)) {
            $message = "✓ Pembayaran denda berhasil dicatat!";
        } else {
            $error = "Error: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Denda - Sewa Kendaraan</title>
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
            <li><a href="pengembalian.php">↩️ Pengembalian</a></li>
            <li><a href="denda.php" class="active">💰 Denda</a></li>
            <li><a href="laporan.php">📑 Laporan</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <h2>💰 Manajemen Denda</h2>
            
            <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <h3>📋 Daftar Denda Belum Lunas</h3>
            <table>
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Kendaraan</th>
                        <th>Total Denda</th>
                        <th>Rincian Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT ts.*, p.nama as nama_pelanggan, k.nomor_plat, k.jenis
                              FROM transaksi_sewa ts
                              JOIN pelanggan p ON ts.pelanggan_id = p.id
                              JOIN kendaraan k ON ts.kendaraan_id = k.id
                              WHERE ts.denda_total > 0 AND ts.status_pembayaran = 'belum_bayar'
                              ORDER BY ts.updated_at DESC";
                    $result = mysqli_query($koneksi, $query);
                    
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            // Ambil rincian denda
                            $denda_result = mysqli_query($koneksi, "SELECT * FROM denda WHERE transaksi_id='{$row['id']}'");
                            $rincian = '';
                            while ($d = mysqli_fetch_assoc($denda_result)) {
                                $rincian .= "• " . $d['tipe_denda'] . ": Rp " . number_format($d['jumlah_denda'], 0, ',', '.') . " (" . $d['keterangan'] . ")<br>";
                            }
                            ?>
                            <tr>
                                <td><?php echo $row['nomor_transaksi']; ?></td>
                                <td><?php echo $row['nama_pelanggan']; ?></td>
                                <td><?php echo $row['nomor_plat']; ?> (<?php echo $row['jenis']; ?>)</td>
                                <td><strong>Rp <?php echo number_format($row['denda_total'], 0, ',', '.'); ?></strong></td>
                                <td><?php echo $rincian; ?></td>
                                <td>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Konfirmasi pembayaran denda?');">
                                        <input type="hidden" name="action" value="bayar">
                                        <input type="hidden" name="transaksi_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" class="btn btn-success btn-small">💳 Lunas</button>
                                    </form>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center;'>Semua denda sudah lunas! 🎉</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <h3 style="margin-top:50px;">✅ Riwayat Denda yang Sudah Lunas</h3>
            <table>
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Kendaraan</th>
                        <th>Total Denda</th>
                        <th>Tanggal Lunas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT ts.*, p.nama as nama_pelanggan, k.nomor_plat, k.jenis
                              FROM transaksi_sewa ts
                              JOIN pelanggan p ON ts.pelanggan_id = p.id
                              JOIN kendaraan k ON ts.kendaraan_id = k.id
                              WHERE ts.denda_total > 0 AND ts.status_pembayaran = 'lunas'
                              ORDER BY ts.updated_at DESC LIMIT 20";
                    $result = mysqli_query($koneksi, $query);
                    
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <tr>
                                <td><?php echo $row['nomor_transaksi']; ?></td>
                                <td><?php echo $row['nama_pelanggan']; ?></td>
                                <td><?php echo $row['nomor_plat']; ?> (<?php echo $row['jenis']; ?>)</td>
                                <td>Rp <?php echo number_format($row['denda_total'], 0, ',', '.'); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['updated_at'])); ?></td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center;'>Belum ada riwayat denda lunas</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <h3 style="margin-top:50px;">📊 Statistik Denda</h3>
            <table style="max-width:500px;">
                <tbody>
                    <?php
                    $total_belum_lunas = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(denda_total) as total FROM transaksi_sewa WHERE status_pembayaran = 'belum_bayar'"))['total'] ?? 0;
                    $total_sudah_lunas = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(denda_total) as total FROM transaksi_sewa WHERE status_pembayaran = 'lunas'"))['total'] ?? 0;
                    $total_denda = $total_belum_lunas + $total_sudah_lunas;
                    ?>
                    <tr>
                        <td style="padding:10px;"><strong>Total Denda Belum Lunas:</strong></td>
                        <td style="padding:10px; text-align:right;"><strong style="color:#e74c3c;">Rp <?php echo number_format($total_belum_lunas, 0, ',', '.'); ?></strong></td>
                    </tr>
                    <tr style="background-color:#f9f9f9;">
                        <td style="padding:10px;"><strong>Total Denda Sudah Lunas:</strong></td>
                        <td style="padding:10px; text-align:right;"><strong style="color:#27ae60;">Rp <?php echo number_format($total_sudah_lunas, 0, ',', '.'); ?></strong></td>
                    </tr>
                    <tr>
                        <td style="padding:10px;"><strong>Total Denda Keseluruhan:</strong></td>
                        <td style="padding:10px; text-align:right;"><strong>Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
