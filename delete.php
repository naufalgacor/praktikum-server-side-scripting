<?php
require_once 'includes/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';

if ($id > 0) {
    try {
        // Cek apakah menu ada
        $stmt = $pdo->prepare("SELECT name FROM coffee_menu WHERE id = ?");
        $stmt->execute([$id]);
        $menu = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($menu) {
            // Hapus menu
            $stmt = $pdo->prepare("DELETE FROM coffee_menu WHERE id = ?");
            $stmt->execute([$id]);
            
            header("Location: index.php?success=" . urlencode("Menu '" . $menu['name'] . "' berhasil dihapus!"));
            exit;
        } else {
            header("Location: index.php?error=" . urlencode("Menu tidak ditemukan!"));
            exit;
        }
    } catch (PDOException $e) {
        header("Location: index.php?error=" . urlencode("Terjadi kesalahan saat menghapus menu!"));
        exit;
    }
} else {
    header("Location: index.php?error=" . urlencode("ID menu tidak valid!"));
    exit;
}
?>
