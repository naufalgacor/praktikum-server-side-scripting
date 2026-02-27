<?php
require_once 'includes/config.php';

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
            $stmt = $pdo->prepare("INSERT INTO coffee_menu (name, description, price, category) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $description, (float)$price, $category]);
            
            header("Location: index.php?success=" . urlencode("Menu '$name' berhasil ditambahkan!"));
            exit;
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan saat menambah menu: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu - JunoCoffee</title>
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
            <h1>Tambah Menu Baru</h1>
            <p>Tambahkan menu kopi favorit Anda ke dalam koleksi kami</p>
        </header>

        <?php if ($error): ?>
            <div class="alert alert-error">✗ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" onsubmit="return validateForm(event)">
                <div class="form-group">
                    <label for="name">Nama Menu *</label>
                    <input type="text" id="name" name="name" placeholder="contoh: Espresso Premium" 
                        value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="category">Kategori *</label>
                    <select id="category" name="category" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Kopi" <?php echo isset($_POST['category']) && $_POST['category'] === 'Kopi' ? 'selected' : ''; ?>>☕ Kopi</option>
                        <option value="Teh" <?php echo isset($_POST['category']) && $_POST['category'] === 'Teh' ? 'selected' : ''; ?>>🍵 Teh</option>
                        <option value="Coklat" <?php echo isset($_POST['category']) && $_POST['category'] === 'Coklat' ? 'selected' : ''; ?>>🍫 Coklat</option>
                        <option value="Minuman Dingin" <?php echo isset($_POST['category']) && $_POST['category'] === 'Minuman Dingin' ? 'selected' : ''; ?>>🧊 Minuman Dingin</option>
                        <option value="Snack" <?php echo isset($_POST['category']) && $_POST['category'] === 'Snack' ? 'selected' : ''; ?>>🥐 Snack</option>
                        <option value="Kue" <?php echo isset($_POST['category']) && $_POST['category'] === 'Kue' ? 'selected' : ''; ?>>🎂 Kue</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi *</label>
                    <textarea id="description" name="description" placeholder="Deskripsikan menu Anda... contoh: Kopi premium dari Arabika terbaik dengan aroma yang kaya" required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="price">Harga (Rp) *</label>
                    <input type="number" id="price" name="price" placeholder="contoh: 30000" step="1000" 
                        value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>" required>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">Simpan Menu</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 JunoCoffee.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
