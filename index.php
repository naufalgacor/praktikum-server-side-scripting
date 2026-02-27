<?php
require_once 'includes/config.php';

$category_filter = isset($_GET['category']) ? $_GET['category'] : null;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'name';

// Query dasar
$query = "SELECT * FROM coffee_menu WHERE 1=1";
$params = [];

// Filter kategori
if ($category_filter) {
    $query .= " AND category = ?";
    $params[] = $category_filter;
}

// Sort
$allowed_sorts = ['name', 'price_asc', 'price_desc', 'newest'];
if (in_array($sort, $allowed_sorts)) {
    switch ($sort) {
        case 'price_asc':
            $query .= " ORDER BY price ASC";
            break;
        case 'price_desc':
            $query .= " ORDER BY price DESC";
            break;
        case 'newest':
            $query .= " ORDER BY created_at DESC";
            break;
        default:
            $query .= " ORDER BY name ASC";
    }
} else {
    $query .= " ORDER BY name ASC";
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$menu_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil kategori unik untuk filter
$categories_result = $pdo->query("SELECT DISTINCT category FROM coffee_menu ORDER BY category");
$categories = $categories_result->fetchAll(PDO::FETCH_COLUMN);

// Pesan alert jika ada
$success = isset($_GET['success']) ? $_GET['success'] : null;
$error = isset($_GET['error']) ? $_GET['error'] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>☕ Coffee Shop - Menu Kami</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="navbar-container">
            <a href="index.php" class="logo">☕ Juno Coffee</a>
            <ul class="nav-links">
                <li><a href="index.php">Menu</a></li>
                <li><a href="create.php">Tambah Menu</a></li>
                <li><a href="about.php">Tentang</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container">
        <!-- Header -->
        <header>
            <h1>☕ Selamat Datang di Juno Coffee</h1>
            <p>Jelajahi koleksi kopi premium kami dengan cita rasa yang sempurna</p>
        </header>

        <!-- Alerts -->
        <?php if ($success): ?>
            <div class="alert alert-success">
                ✓ <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">
                ✗ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Menu Controls -->
        <div class="menu-controls">
            <a href="create.php" class="btn btn-primary">+ Tambah Menu Baru</a>
            
            <div class="filter-group">
                <select id="categoryFilter" onchange="filterByCategory()">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" 
                            <?php echo ($category_filter === $cat) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select id="sortBy" onchange="sortBy()">
                    <option value="name" <?php echo ($sort === 'name') ? 'selected' : ''; ?>>Nama (A-Z)</option>
                    <option value="price_asc" <?php echo ($sort === 'price_asc') ? 'selected' : ''; ?>>Harga Terendah</option>
                    <option value="price_desc" <?php echo ($sort === 'price_desc') ? 'selected' : ''; ?>>Harga Tertinggi</option>
                    <option value="newest" <?php echo ($sort === 'newest') ? 'selected' : ''; ?>>Terbaru</option>
                </select>
            </div>
        </div>

        <!-- Menu Grid -->
        <?php if (count($menu_items) > 0): ?>
            <div class="menu-grid">
                <?php foreach ($menu_items as $item): ?>
                    <div class="menu-card">
                        <div class="menu-image">
                            <?php
                            $icons = [
                                'Kopi' => '☕',
                                'Teh' => '🍵',
                                'Coklat' => '🍫',
                                'Minuman Dingin' => '🧊',
                                'Snack' => '🥐',
                                'Kue' => '🎂'
                            ];
                            echo isset($icons[$item['category']]) ? $icons[$item['category']] : '☕';
                            ?>
                        </div>
                        <div class="menu-content">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <span class="category"><?php echo htmlspecialchars($item['category']); ?></span>
                            <p><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="menu-footer">
                                <span class="price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></span>
                                <div class="menu-actions">
                                    <a href="edit.php?id=<?php echo $item['id']; ?>" class="btn btn-edit">Edit</a>
                                    <button class="btn btn-danger" onclick="confirmDelete(<?php echo $item['id']; ?>, '<?php echo addslashes(htmlspecialchars($item['name'])); ?>')">Hapus</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h2>Menu Kosong</h2>
                <p>Belum ada menu yang ditambahkan. Mulai dengan membuat menu baru!</p>
                <a href="create.php" class="btn btn-primary">Tambah Menu Pertama</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 JunoCoffe.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
