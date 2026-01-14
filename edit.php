<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Ambil ID dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data menu berdasarkan ID
$menu = getMenuById($conn, $id);

// Jika data tidak ditemukan, redirect ke index
if (!$menu) {
    header("Location: index.php?error=Menu tidak ditemukan!");
    exit();
}

// Proses update data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_menu = mysqli_real_escape_string($conn, $_POST['nama_menu']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    // Validasi harga dan stok
    if ($harga <= 0 || $stok < 0) {
        $error = "Harga harus lebih dari 0 dan stok tidak boleh negatif!";
    } else {
        $query = "UPDATE menu SET 
                  nama_menu = '$nama_menu',
                  kategori = '$kategori',
                  harga = '$harga',
                  stok = '$stok',
                  deskripsi = '$deskripsi'
                  WHERE id_menu = $id";
        
        if (mysqli_query($conn, $query)) {
            header("Location: index.php?success=Menu berhasil diperbarui!");
            exit();
        } else {
            $error = "Gagal mengupdate menu: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Warung Makan Bahagia</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="header-content">
                <h1><i class="fas fa-edit"></i> Edit Menu</h1>
                <a href="index.php" class="btn btn-kembali">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Menu
                </a>
            </div>
        </header>

        <main class="main-content">
            <div class="form-container">
                <div class="form-header">
                    <h2><i class="fas fa-edit"></i> Edit Menu: <?php echo $menu['nama_menu']; ?></h2>
                    <p>Terakhir diupdate: <?php echo date('d F Y H:i', strtotime($menu['tanggal_ditambahkan'])); ?></p>
                </div>

                <?php if(isset($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?php echo $error; ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="" class="menu-form">
                    <div class="form-group">
                        <label for="nama_menu"><i class="fas fa-utensils"></i> Nama Menu</label>
                        <input type="text" id="nama_menu" name="nama_menu" required 
                               value="<?php echo $menu['nama_menu']; ?>">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="kategori"><i class="fas fa-tags"></i> Kategori</label>
                            <select id="kategori" name="kategori" required>
                                <option value="Makanan" <?php echo ($menu['kategori'] == 'Makanan') ? 'selected' : ''; ?>>Makanan</option>
                                <option value="Minuman" <?php echo ($menu['kategori'] == 'Minuman') ? 'selected' : ''; ?>>Minuman</option>
                                <option value="Snack" <?php echo ($menu['kategori'] == 'Snack') ? 'selected' : ''; ?>>Snack</option>
                                <option value="Lainnya" <?php echo ($menu['kategori'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="harga"><i class="fas fa-money-bill-wave"></i> Harga (Rp)</label>
                            <input type="number" id="harga" name="harga" required 
                                   value="<?php echo $menu['harga']; ?>">
                        </div>

                        <div class="form-group">
                            <label for="stok"><i class="fas fa-boxes"></i> Stok</label>
                            <input type="number" id="stok" name="stok" required 
                                   value="<?php echo $menu['stok']; ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi"><i class="fas fa-file-alt"></i> Deskripsi Menu</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4"><?php echo $menu['deskripsi']; ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-simpan">
                            <i class="fas fa-save"></i> Update Menu
                        </button>
                        <a href="index.php" class="btn btn-batal">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </main>

        <footer>
            <div class="footer-content">
                <p>&copy; <?php echo date('Y'); ?> Warung Makan Bahagia - Edit Menu</p>
            </div>
        </footer>
    </div>
</body>
</html>
<?php mysqli_close($conn); ?>