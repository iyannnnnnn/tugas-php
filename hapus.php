<?php
require_once 'config/database.php';

// Ambil ID dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Ambil nama menu sebelum dihapus untuk pesan
    $query_select = "SELECT nama_menu FROM menu WHERE id_menu = $id";
    $result = mysqli_query($conn, $query_select);
    $menu = mysqli_fetch_assoc($result);
    $nama_menu = $menu ? $menu['nama_menu'] : '';
    
    // Query untuk menghapus data
    $query = "DELETE FROM menu WHERE id_menu = $id";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?success=Menu '$nama_menu' berhasil dihapus!");
    } else {
        header("Location: index.php?error=Gagal menghapus menu: " . urlencode(mysqli_error($conn)));
    }
} else {
    header("Location: index.php?error=ID tidak valid!");
}

mysqli_close($conn);
?>