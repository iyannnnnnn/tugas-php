<?php
// Include konfigurasi database
require_once 'config/database.php';
require_once 'includes/functions.php';

// Ambil semua data menu
$menu = getAllMenu($conn);
$total_menu = countMenu($conn);
$kategori_stats = getKategoriStats($conn);
$total_pendapatan = getTotalPendapatan($conn);

// Filter berdasarkan kategori jika ada
$kategori_filter = isset($_GET['kategori']) ? $_GET['kategori'] : null;
if ($kategori_filter) {
    $menu = getAllMenu($conn, $kategori_filter);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warung Makan Bahagia - Manajemen Menu</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="header-content">
                <h1><i class="fas fa-utensils"></i> Warung Makan Bahagia</h1>
                <p class="subtitle">Sistem Manajemen Menu Warung Makan</p>
            </div>
        </header>

        <div class="dashboard">
            <div class="stats-grid">
                <div class="stat-card total-menu">
                    <div class="stat-icon">
                        <i class="fas fa-list"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Menu</h3>
                        <p><?php echo $total_menu; ?> Menu</p>
                    </div>
                </div>

                <div class="stat-card makanan">
                    <div class="stat-icon">
                        <i class="fas fa-hamburger"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Makanan</h3>
                        <p><?php echo isset($kategori_stats['Makanan']) ? $kategori_stats['Makanan'] : 0; ?> Menu</p>
                    </div>
                </div>

                <div class="stat-card minuman">
                    <div class="stat-icon">
                        <i class="fas fa-coffee"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Minuman</h3>
                        <p><?php echo isset($kategori_stats['Minuman']) ? $kategori_stats['Minuman'] : 0; ?> Menu</p>
                    </div>
                </div>

                <div class="stat-card pendapatan">
                    <div class="stat-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Nilai Stok</h3>
                        <p><?php echo formatHarga($total_pendapatan); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="action-bar">
            <div class="filter-section">
                <form method="GET" action="" class="filter-form">
                    <select name="kategori" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        <option value="Makanan" <?php echo ($kategori_filter == 'Makanan') ? 'selected' : ''; ?>>Makanan</option>
                        <option value="Minuman" <?php echo ($kategori_filter == 'Minuman') ? 'selected' : ''; ?>>Minuman</option>
                        <option value="Snack" <?php echo ($kategori_filter == 'Snack') ? 'selected' : ''; ?>>Snack</option>
                        <option value="Lainnya" <?php echo ($kategori_filter == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                    </select>
                </form>
            </div>
            <div class="button-section">
                <a href="tambah.php" class="btn btn-tambah">
                    <i class="fas fa-plus-circle"></i> Tambah Menu Baru
                </a>
            </div>
        </div>

        <main class="main-content">
            <div class="table-container">
                <h2><i class="fas fa-book-open"></i> Daftar Menu Warung Makan</h2>
                
                <?php if(mysqli_num_rows($menu) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Deskripsi</th>
                            <th>Tanggal Ditambahkan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_assoc($menu)): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td class="nama-menu">
                                <strong><?php echo $row['nama_menu']; ?></strong>
                            </td>
                            <td>
                                <span class="kategori-badge kategori-<?php echo strtolower($row['kategori']); ?>">
                                    <i class="fas 
                                        <?php 
                                        switch($row['kategori']) {
                                            case 'Makanan': echo 'fa-utensils'; break;
                                            case 'Minuman': echo 'fa-glass-whiskey'; break;
                                            case 'Snack': echo 'fa-cookie-bite'; break;
                                            default: echo 'fa-ellipsis-h';
                                        }
                                        ?>
                                    "></i>
                                    <?php echo $row['kategori']; ?>
                                </span>
                            </td>
                            <td class="harga"><?php echo formatHarga($row['harga']); ?></td>
                            <td>
                                <span class="stok-indicator <?php echo $row['stok'] > 10 ? 'stok-tinggi' : ($row['stok'] > 0 ? 'stok-sedang' : 'stok-habis'); ?>">
                                    <?php echo $row['stok']; ?> porsi
                                </span>
                            </td>
                            <td class="deskripsi"><?php echo $row['deskripsi']; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['tanggal_ditambahkan'])); ?></td>
                            <td class="aksi">
                                <div class="btn-group">
                                    <a href="edit.php?id=<?php echo $row['id_menu']; ?>" class="btn btn-edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="hapus.php?id=<?php echo $row['id_menu']; ?>" 
                                       class="btn btn-hapus" 
                                       onclick="return confirm('Yakin ingin menghapus menu <?php echo $row['nama_menu']; ?>?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-utensils fa-4x"></i>
                    <h3>Belum ada menu tersedia</h3>
                    <p>Tambahkan menu pertama Anda dengan menekan tombol "Tambah Menu Baru"</p>
                    <a href="tambah.php" class="btn btn-tambah">
                        <i class="fas fa-plus-circle"></i> Tambah Menu Pertama
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </main>

        <footer>
            <div class="footer-content">
                <p>&copy; <?php echo date('Y'); ?> Warung Makan Bahagia - Sistem Manajemen Menu</p>
                <p class="footer-info">Total <?php echo $total_menu; ?> menu | 
                    <?php echo date('d F Y H:i:s'); ?></p>
            </div>
        </footer>
    </div>

    <script>
        // Notifikasi jika ada parameter success di URL
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('success')) {
            const message = urlParams.get('success');
            showNotification(message, 'success');
        }
        if (urlParams.has('error')) {
            const message = urlParams.get('error');
            showNotification(message, 'error');
        }

        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                ${message}
                <button onclick="this.parentElement.remove()">&times;</button>
            `;
            document.body.appendChild(notification);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 5000);
        }
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>