<?php
require_once '../includes/check_auth.php';
require_once '../config/koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Sewa Kendaraan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .print-btn {
            margin: 20px 0;
        }
        @media print {
            .sidebar, .navbar, .print-btn, .no-print {
                display: none !important;
            }
            .main-content {
                margin-left: 0;
                margin-top: 0;
            }
        }
    </style>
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
            <li><a href="denda.php">💰 Denda</a></li>
            <li><a href="laporan.php" class="active">📑 Laporan</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <h2>📑 Laporan</h2>
            
            <button onclick="window.print()" class="btn btn-primary print-btn">🖨️ Cetak Laporan</button>

            <h3>📋 Laporan Riwayat Transaksi</h3>
            <p style="color:#666; font-size:13px;">Laporan hingga tanggal: <strong><?php echo date('d/m/Y H:i'); ?></strong></p>
            
            <table>
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Kendaraan</th>
                        <th>Tanggal Sewa</th>
                        <th>Tanggal Kembali</th>
                        <th>Durasi</th>
                        <th>Harga</th>
                        <th>Denda</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT ts.*, p.nama as nama_pelanggan, k.nomor_plat, k.jenis
                              FROM transaksi_sewa ts
                              JOIN pelanggan p ON ts.pelanggan_id = p.id
                              JOIN kendaraan k ON ts.kendaraan_id = k.id
                              ORDER BY ts.created_at DESC";
                    $result = mysqli_query($koneksi, $query);
                    
                    $total_harga = 0;
                    $total_denda = 0;
                    $total_pendapatan = 0;
                    
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $total_harga += $row['harga_total'];
                            $total_denda += $row['denda_total'];
                            $total_pendapatan += $row['harga_total'] + $row['denda_total'];
                            
                            $status_badge = $row['status_sewa'] == 'aktif' ? 'badge-warning' : 'badge-success';
                            ?>
                            <tr>
                                <td><?php echo $row['nomor_transaksi']; ?></td>
                                <td><?php echo $row['nama_pelanggan']; ?></td>
                                <td><?php echo $row['nomor_plat']; ?> (<?php echo $row['jenis']; ?>)</td>
                                <td><?php echo date('d/m/Y', strtotime($row['tanggal_sewa'])); ?></td>
                                <td><?php echo $row['tanggal_kembali'] ? date('d/m/Y', strtotime($row['tanggal_kembali'])) : '-'; ?></td>
                                <td><?php echo $row['durasi_sewa']; ?> hari</td>
                                <td>Rp <?php echo number_format($row['harga_total'], 0, ',', '.'); ?></td>
                                <td>Rp <?php echo number_format($row['denda_total'], 0, ',', '.'); ?></td>
                                <td><span class="badge <?php echo $status_badge; ?>"><?php echo ucfirst($row['status_sewa']); ?></span></td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='9' style='text-align:center;'>Belum ada data transaksi</td></tr>";
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr style="background-color:#f0f0f0; font-weight:bold;">
                        <td colspan="6" style="padding:10px; text-align:right;">TOTAL:</td>
                        <td style="padding:10px;">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></td>
                        <td style="padding:10px;">Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></td>
                        <td style="padding:10px;">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></td>
                    </tr>
                </tfoot>
            </table>

            <h3 style="margin-top:50px;">🚌 Laporan Stok Kendaraan</h3>
            <table>
                <thead>
                    <tr>
                        <th>No. Plat</th>
                        <th>Jenis</th>
                        <th>Merk</th>
                        <th>Model</th>
                        <th>Status</th>
                        <th>Total Sewa</th>
                        <th>Harga/Hari</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT k.*, COUNT(ts.id) as total_sewa
                              FROM kendaraan k
                              LEFT JOIN transaksi_sewa ts ON k.id = ts.kendaraan_id
                              GROUP BY k.id
                              ORDER BY k.nomor_plat";
                    $result = mysqli_query($koneksi, $query);
                    
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $status_badge = $row['status'] == 'tersedia' ? 'badge-success' : 'badge-warning';
                            ?>
                            <tr>
                                <td><?php echo $row['nomor_plat']; ?></td>
                                <td><?php echo $row['jenis']; ?></td>
                                <td><?php echo $row['merk']; ?></td>
                                <td><?php echo $row['model']; ?></td>
                                <td><span class="badge <?php echo $status_badge; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                <td><?php echo $row['total_sewa']; ?> kali</td>
                                <td>Rp <?php echo number_format($row['harga_sewa_hari'], 0, ',', '.'); ?></td>
                            </tr>
                            <?php
                        }
                    }
                    ?>
                </tbody>
            </table>

            <h3 style="margin-top:50px;">👥 Laporan Pelanggan Aktif</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Identitas</th>
                        <th>No. Telepon</th>
                        <th>Email</th>
                        <th>Total Sewa</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT p.*, COUNT(ts.id) as total_sewa
                              FROM pelanggan p
                              LEFT JOIN transaksi_sewa ts ON p.id = ts.pelanggan_id
                              GROUP BY p.id
                              ORDER BY total_sewa DESC";
                    $result = mysqli_query($koneksi, $query);
                    
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $status_badge = $row['status'] == 'aktif' ? 'badge-success' : 'badge-danger';
                            ?>
                            <tr>
                                <td><?php echo $row['nama']; ?></td>
                                <td><?php echo $row['tipe_identitas'] . ' - ' . $row['no_identitas']; ?></td>
                                <td><?php echo $row['no_telepon']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['total_sewa']; ?> kali</td>
                                <td><span class="badge <?php echo $status_badge; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                            </tr>
                            <?php
                        }
                    }
                    ?>
                </tbody>
            </table>

            <div style="margin-top:50px; padding:20px; background-color:#f9f9f9; border-radius:5px;">
                <p style="color:#666; font-size:12px;">
                    Laporan ini dihasilkan oleh Sistem Manajemen Sewa Kendaraan<br>
                    Dicetak pada: <strong><?php echo date('d/m/Y H:i'); ?></strong>
                </p>
            </div>
        </div>
    </main>
</body>
</html>
