<?php
require_once 'includes/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';
$success = false;
$menu_item = null;

// Ambil data menu
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM coffee_menu WHERE id = ?");
    $stmt->execute([$id]);
    $menu_item = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$menu_item) {
        $error = 'Menu tidak ditemukan!';
    }
} else {
    $error = 'ID menu tidak valid!';
}

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$error) {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $price = isset($_POST['price']) ? trim($_POST['price']) : '';
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';

    // Validasi
    if (empty($name) || empty($description) || empty($price) || empty($category)) {
        $error = 'Semua field harus diisi!';
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = 'Harga harus berupa angka positif!';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE coffee_menu SET name = ?, description = ?, price = ?, category = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            $stmt->execute([$name, $description, (float)$price, $category, $id]);
            
            header("Location: index.php?success=" . urlencode("Menu '$name' berhasil diperbarui!"));
            exit;
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan saat mengubah menu: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - CoffeeHub</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="navbar-container">
            <a href="index.php" class="logo">☕ JunoCoffee</a>
            <ul class="nav-links">
                <li><a href="index.php">Menu</a></li>
                <li><a href="create.php">Tambah Menu</a></li>
                <li><a href="about.php">Tentang</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container">
        <header>
            <h1>Edit Menu</h1>
            <p>Perbarui informasi menu kopi Anda</p>
        </header>

        <?php if ($error): ?>
            <div class="alert alert-error">✗ <?php echo htmlspecialchars($error); ?></div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="index.php" class="btn btn-primary">Kembali ke Menu</a>
            </div>
        <?php elseif ($menu_item): ?>
            <div class="form-container">
                <form method="POST" onsubmit="return validateForm(event)">
                    <div class="form-group">
                        <label for="name">Nama Menu *</label>
                        <input type="text" id="name" name="name" placeholder="contoh: Espresso Premium" 
                            value="<?php echo htmlspecialchars($menu_item['name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="category">Kategori *</label>
                        <select id="category" name="category" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Kopi" <?php echo $menu_item['category'] === 'Kopi' ? 'selected' : ''; ?>>☕ Kopi</option>
                            <option value="Teh" <?php echo $menu_item['category'] === 'Teh' ? 'selected' : ''; ?>>🍵 Teh</option>
                            <option value="Coklat" <?php echo $menu_item['category'] === 'Coklat' ? 'selected' : ''; ?>>🍫 Coklat</option>
                            <option value="Minuman Dingin" <?php echo $menu_item['category'] === 'Minuman Dingin' ? 'selected' : ''; ?>>🧊 Minuman Dingin</option>
                            <option value="Snack" <?php echo $menu_item['category'] === 'Snack' ? 'selected' : ''; ?>>🥐 Snack</option>
                            <option value="Kue" <?php echo $menu_item['category'] === 'Kue' ? 'selected' : ''; ?>>🎂 Kue</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi *</label>
                        <textarea id="description" name="description" placeholder="Deskripsikan menu Anda..." required><?php echo htmlspecialchars($menu_item['description']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="price">Harga (Rp) *</label>
                        <input type="number" id="price" name="price" placeholder="contoh: 30000" step="1000" 
                            value="<?php echo htmlspecialchars($menu_item['price']); ?>" required>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 JunoCoffee.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
