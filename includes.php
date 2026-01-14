<?php
// Fungsi untuk mendapatkan semua data menu
function getAllMenu($conn, $kategori = null) {
    if ($kategori) {
        $query = "SELECT * FROM menu WHERE kategori = '$kategori' ORDER BY nama_menu ASC";
    } else {
        $query = "SELECT * FROM menu ORDER BY kategori, nama_menu ASC";
    }
    $result = mysqli_query($conn, $query);
    return $result;
}

// Fungsi untuk mendapatkan menu berdasarkan ID
function getMenuById($conn, $id) {
    $query = "SELECT * FROM menu WHERE id_menu = $id";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// Fungsi untuk menghitung total menu
function countMenu($conn) {
    $query = "SELECT COUNT(*) as total FROM menu";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
    return $data['total'];
}

// Fungsi untuk format harga
function formatHarga($harga) {
    return 'Rp ' . number_format($harga, 0, ',', '.');
}

// Fungsi untuk mendapatkan kategori dengan jumlah menu
function getKategoriStats($conn) {
    $query = "SELECT kategori, COUNT(*) as jumlah FROM menu GROUP BY kategori";
    $result = mysqli_query($conn, $query);
    $stats = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $stats[$row['kategori']] = $row['jumlah'];
    }
    return $stats;
}

// Fungsi untuk mendapatkan total pendapatan potensial
function getTotalPendapatan($conn) {
    $query = "SELECT SUM(harga * stok) as total FROM menu";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
    return $data['total'] ? $data['total'] : 0;
}
?>