<?php
require_once '../includes/check_auth.php';
require_once '../config/koneksi.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$message = '';
$error = '';

// Proses tambah/edit pelanggan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action_post = $_POST['action'];
    
    if ($action_post == 'add') {
        $nama = escape($_POST['nama']);
        $no_identitas = escape($_POST['no_identitas']);
        $tipe_identitas = escape($_POST['tipe_identitas']);
        $alamat = escape($_POST['alamat']);
        $no_telepon = escape($_POST['no_telepon']);
        $email = escape($_POST['email']);
        
        $query = "INSERT INTO pelanggan (nama, no_identitas, tipe_identitas, alamat, no_telepon, email) 
                  VALUES ('$nama', '$no_identitas', '$tipe_identitas', '$alamat', '$no_telepon', '$email')";
        
        if (mysqli_query($koneksi, $query)) {
            $message = "✓ Pelanggan berhasil ditambahkan!";
        } else {
            $error = "Error: " . mysqli_error($koneksi);
        }
    }
    
    if ($action_post == 'edit') {
        $id = escape($_POST['id']);
        $nama = escape($_POST['nama']);
        $no_identitas = escape($_POST['no_identitas']);
        $tipe_identitas = escape($_POST['tipe_identitas']);
        $alamat = escape($_POST['alamat']);
        $no_telepon = escape($_POST['no_telepon']);
        $email = escape($_POST['email']);
        $status = escape($_POST['status']);
        
        $query = "UPDATE pelanggan SET nama='$nama', no_identitas='$no_identitas', tipe_identitas='$tipe_identitas', 
                  alamat='$alamat', no_telepon='$no_telepon', email='$email', status='$status' WHERE id='$id'";
        
        if (mysqli_query($koneksi, $query)) {
            $message = "✓ Pelanggan berhasil diperbarui!";
            $action = 'list';
        } else {
            $error = "Error: " . mysqli_error($koneksi);
        }
    }
    
    if ($action_post == 'delete') {
        $id = escape($_POST['id']);
        $query = "DELETE FROM pelanggan WHERE id='$id'";
        
        if (mysqli_query($koneksi, $query)) {
            $message = "✓ Pelanggan berhasil dihapus!";
        } else {
            $error = "Error: " . mysqli_error($koneksi);
        }
    }
}

// Ambil data untuk edit
$pelanggan_edit = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $id = escape($_GET['id']);
    $result = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id='$id'");
    $pelanggan_edit = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Pelanggan - Sewa Kendaraan</title>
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
            <li><a href="pelanggan.php" class="active">👥 Data Pelanggan</a></li>
            <li><a href="sewa.php">📋 Penyewaan</a></li>
            <li><a href="pengembalian.php">↩️ Pengembalian</a></li>
            <li><a href="denda.php">💰 Denda</a></li>
            <li><a href="laporan.php">📑 Laporan</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <h2>👥 Data Pelanggan</h2>
            
            <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($action == 'list'): ?>
                <a href="?action=add" class="btn btn-primary">➕ Tambah Pelanggan</a>
                
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Tipe Identitas</th>
                            <th>No. Identitas</th>
                            <th>No. Telepon</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM pelanggan ORDER BY created_at DESC";
                        $result = mysqli_query($koneksi, $query);
                        
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $status_badge = $row['status'] == 'aktif' ? 'badge-success' : 'badge-danger';
                                ?>
                                <tr>
                                    <td><?php echo $row['nama']; ?></td>
                                    <td><?php echo $row['tipe_identitas']; ?></td>
                                    <td><?php echo $row['no_identitas']; ?></td>
                                    <td><?php echo $row['no_telepon']; ?></td>
                                    <td><?php echo $row['email']; ?></td>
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
                            echo "<tr><td colspan='7' style='text-align:center;'>Belum ada data pelanggan</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>

            <?php elseif ($action == 'add' || $action == 'edit'): ?>
                <h3><?php echo $action == 'add' ? 'Tambah Pelanggan Baru' : 'Edit Pelanggan'; ?></h3>
                
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $action; ?>">
                    <?php if ($action == 'edit'): ?>
                    <input type="hidden" name="id" value="<?php echo $pelanggan_edit['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nama Lengkap *</label>
                            <input type="text" name="nama" value="<?php echo $action == 'edit' ? $pelanggan_edit['nama'] : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Tipe Identitas *</label>
                            <select name="tipe_identitas" required>
                                <option value="">-- Pilih --</option>
                                <option value="KTP" <?php echo ($action == 'edit' && $pelanggan_edit['tipe_identitas'] == 'KTP') ? 'selected' : ''; ?>>KTP</option>
                                <option value="Paspor" <?php echo ($action == 'edit' && $pelanggan_edit['tipe_identitas'] == 'Paspor') ? 'selected' : ''; ?>>Paspor</option>
                                <option value="SIM" <?php echo ($action == 'edit' && $pelanggan_edit['tipe_identitas'] == 'SIM') ? 'selected' : ''; ?>>SIM</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>No. Identitas *</label>
                        <input type="text" name="no_identitas" value="<?php echo $action == 'edit' ? $pelanggan_edit['no_identitas'] : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Alamat *</label>
                        <textarea name="alamat" required><?php echo $action == 'edit' ? $pelanggan_edit['alamat'] : ''; ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>No. Telepon *</label>
                            <input type="text" name="no_telepon" value="<?php echo $action == 'edit' ? $pelanggan_edit['no_telepon'] : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?php echo $action == 'edit' ? $pelanggan_edit['email'] : ''; ?>">
                        </div>
                    </div>

                    <?php if ($action == 'edit'): ?>
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" required>
                            <option value="aktif" <?php echo $pelanggan_edit['status'] == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="nonaktif" <?php echo $pelanggan_edit['status'] == 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                        </select>
                    </div>
                    <?php endif; ?>

                    <div style="display:flex; gap:10px;">
                        <button type="submit" class="btn btn-success">✓ Simpan</button>
                        <a href="pelanggan.php" class="btn btn-primary">Kembali</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
