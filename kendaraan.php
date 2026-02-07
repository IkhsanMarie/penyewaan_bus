<?php
require_once '../includes/check_auth.php';
require_once '../config/koneksi.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$message = '';
$error = '';

// Proses tambah kendaraan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action_post = $_POST['action'];
    
    if ($action_post == 'add') {
        $nomor_plat = escape($_POST['nomor_plat']);
        $jenis = escape($_POST['jenis']);
        $merk = escape($_POST['merk']);
        $model = escape($_POST['model']);
        $tahun = escape($_POST['tahun']);
        $warna = escape($_POST['warna']);
        $kapasitas = escape($_POST['kapasitas']);
        $harga_sewa = escape($_POST['harga_sewa_hari']);
        $keterangan = escape($_POST['keterangan']);
        
        // Proses upload foto
        $foto = '';
        if (isset($_FILES['foto']) && $_FILES['foto']['size'] > 0) {
            $nama_file = basename($_FILES['foto']['name']);
            $target_dir = '../assets/images/';
            $target_file = $target_dir . time() . '_' . $nama_file;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            
            // Validasi tipe file
            $allowed = array('jpg', 'jpeg', 'png', 'gif');
            if (in_array($imageFileType, $allowed) && $_FILES['foto']['size'] <= 5000000) { // Max 5MB
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                    $foto = 'assets/images/' . time() . '_' . $nama_file;
                } else {
                    $error = "Gagal upload foto!";
                }
            } else {
                $error = "Format file tidak didukung atau ukuran terlalu besar (max 5MB)!";
            }
        }
        
        $query = "INSERT INTO kendaraan (nomor_plat, jenis, merk, model, tahun, warna, kapasitas, harga_sewa_hari, foto, keterangan) 
                  VALUES ('$nomor_plat', '$jenis', '$merk', '$model', '$tahun', '$warna', '$kapasitas', '$harga_sewa', '$foto', '$keterangan')";
        
        if (mysqli_query($koneksi, $query)) {
            $message = "✓ Kendaraan berhasil ditambahkan!";
        } else {
            $error = "Error: " . mysqli_error($koneksi);
        }
    }
    
    if ($action_post == 'edit') {
        $id = escape($_POST['id']);
        $nomor_plat = escape($_POST['nomor_plat']);
        $jenis = escape($_POST['jenis']);
        $merk = escape($_POST['merk']);
        $model = escape($_POST['model']);
        $tahun = escape($_POST['tahun']);
        $warna = escape($_POST['warna']);
        $kapasitas = escape($_POST['kapasitas']);
        $harga_sewa = escape($_POST['harga_sewa_hari']);
        $keterangan = escape($_POST['keterangan']);
        $status = escape($_POST['status']);
        
        $query = "UPDATE kendaraan SET nomor_plat='$nomor_plat', jenis='$jenis', merk='$merk', model='$model', 
                  tahun='$tahun', warna='$warna', kapasitas='$kapasitas', harga_sewa_hari='$harga_sewa', 
                  keterangan='$keterangan', status='$status' WHERE id='$id'";
        
        if (mysqli_query($koneksi, $query)) {
            $message = "✓ Kendaraan berhasil diperbarui!";
            $action = 'list';
        } else {
            $error = "Error: " . mysqli_error($koneksi);
        }
    }
    
    if ($action_post == 'delete') {
        $id = escape($_POST['id']);
        $query = "DELETE FROM kendaraan WHERE id='$id'";
        
        if (mysqli_query($koneksi, $query)) {
            $message = "✓ Kendaraan berhasil dihapus!";
        } else {
            $error = "Error: " . mysqli_error($koneksi);
        }
    }
}

// Ambil data untuk edit
$kendaraan_edit = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $id = escape($_GET['id']);
    $result = mysqli_query($koneksi, "SELECT * FROM kendaraan WHERE id='$id'");
    $kendaraan_edit = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Kendaraan - Sewa Kendaraan</title>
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
            <li><a href="kendaraan.php" class="active">🚌 Data Bus</a></li>
            <li><a href="pelanggan.php">👥 Data Pelanggan</a></li>
            <li><a href="sewa.php">📋 Penyewaan</a></li>
            <li><a href="pengembalian.php">↩️ Pengembalian</a></li>
            <li><a href="denda.php">💰 Denda</a></li>
            <li><a href="laporan.php">📑 Laporan</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <h2>🚌 Data Bus</h2>
            
            <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($action == 'list'): ?>
                <a href="?action=add" class="btn btn-primary">➕ Tambah Bus</a>
                
                <table>
                    <thead>
                        <tr>
                            <th>No Plat</th>
                            <th>Jenis</th>
                            <th>Merk</th>
                            <th>Model</th>
                            <th>Kapasitas</th>
                            <th>Harga/Hari</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM kendaraan ORDER BY created_at DESC";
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
                            <td><?php echo $row['kapasitas']; ?> kursi</td>
                            <td>Rp <?php echo number_format($row['harga_sewa_hari'], 0, ',', '.'); ?></td>
                                    <td><span class="badge <?php echo $status_badge; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                    <td>
                                        <a href="?action=edit&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-small">✏️ Edit</a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-small">🗑️ Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='8' style='text-align:center;'>Belum ada data bus</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>

            <?php elseif ($action == 'add' || $action == 'edit'): ?>
                <h3><?php echo $action == 'add' ? 'Tambah Bus Baru' : 'Edit Bus'; ?></h3>
                
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $action; ?>">
                    <?php if ($action == 'edit'): ?>
                    <input type="hidden" name="id" value="<?php echo $kendaraan_edit['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Nomor Plat *</label>
                        <input type="text" name="nomor_plat" value="<?php echo $action == 'edit' ? $kendaraan_edit['nomor_plat'] : ''; ?>" placeholder="Contoh: B 1001 CD" required>
                    </div>
                    
                    <input type="hidden" name="jenis" value="Bus">

                    <div class="form-row">
                        <div class="form-group">
                            <label>Merk *</label>
                            <input type="text" name="merk" value="<?php echo $action == 'edit' ? $kendaraan_edit['merk'] : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Model *</label>
                            <input type="text" name="model" value="<?php echo $action == 'edit' ? $kendaraan_edit['model'] : ''; ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Tahun *</label>
                            <input type="number" name="tahun" value="<?php echo $action == 'edit' ? $kendaraan_edit['tahun'] : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Warna *</label>
                            <input type="text" name="warna" value="<?php echo $action == 'edit' ? $kendaraan_edit['warna'] : ''; ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Kapasitas (orang) *</label>
                            <input type="number" name="kapasitas" value="<?php echo $action == 'edit' ? $kendaraan_edit['kapasitas'] : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Harga Sewa per Hari (Rp) *</label>
                            <input type="number" name="harga_sewa_hari" value="<?php echo $action == 'edit' ? $kendaraan_edit['harga_sewa_hari'] : ''; ?>" required>
                        </div>
                    </div>

                    <?php if ($action == 'edit'): ?>
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" required>
                            <option value="tersedia" <?php echo $kendaraan_edit['status'] == 'tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                            <option value="sedang_disewa" <?php echo $kendaraan_edit['status'] == 'sedang_disewa' ? 'selected' : ''; ?>>Sedang Disewa</option>
                            <option value="maintenance" <?php echo $kendaraan_edit['status'] == 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                        </select>
                    </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan"><?php echo $action == 'edit' ? $kendaraan_edit['keterangan'] : ''; ?></textarea>
                    </div>

                    <div style="display:flex; gap:10px;">
                        <button type="submit" class="btn btn-success">✓ Simpan</button>
                        <a href="kendaraan.php" class="btn btn-primary">Kembali</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
