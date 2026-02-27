<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - JunoCoffee</title>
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
                <li><a href="about.php" class="active">Tentang</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container">
        <!-- Header About -->
        <header class="about-header">
            <h1>Tentang JunoCoffee</h1>
        </header>

        <!-- About Content -->
        <div class="about-content">
            <section class="about-section">
                <h2>Siapa Kami?</h2>
                <p>
                    JunoCoffee adalah sebuah kafe modern yang berkomitmen untuk memberikan pengalaman minum kopi terbaik. Kami percaya bahwa setiap cangkir kopi adalah karya seni yang dirancang dengan passion dan dedikasi tinggi. Didirikan dengan visi untuk menciptakan ruang yang nyaman bagi para pencinta kopi, JunoCoffee terus berinovasi dalam menyajikan minuman berkualitas premium.
                </p>
            </section>

            <section class="about-section">
                <h2>Misi Kami</h2>
                <p>
                    Misi kami adalah menghadirkan kopi terbaik dengan kualitas internasional kepada masyarakat lokal. Kami bersumber langsung dari petani kopi terpilih dan menggunakan teknik brewing terkini untuk memastikan setiap cangkir memberikan rasa yang sempurna. Kami juga percaya pada keberlanjutan dan tanggung jawab sosial dalam setiap aspek bisnis kami.
                </p>
            </section>

            <section class="about-section">
                <h2>Nilai-Nilai Kami</h2>
                <div class="values-grid">
                    <div class="value-card">
                        <div class="value-icon">🌱</div>
                        <h3>Keberlanjutan</h3>
                        <p>Kami berkomitmen menggunakan bahan-bahan ramah lingkungan dan mendukung praktik pertanian berkelanjutan.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">👥</div>
                        <h3>Komunitas</h3>
                        <p>JunoCoffee adalah tempat berkumpul bagi para pencinta kopi dan tempat berbagi cerita serta ide-ide baru.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">⭐</div>
                        <h3>Kualitas</h3>
                        <p>Kami tidak pernah berkompromi dengan kualitas. Setiap detail penting untuk kepuasan Anda.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">❤️</div>
                        <h3>Passion</h3>
                        <p>Passion kami terhadap kopi tercermin dalam setiap aspek dari apa yang kami lakukan.</p>
                    </div>
                </div>
            </section>

            <section class="about-section">
                <h2>Cerita Kami</h2>
                <p>
                    Perjalanan JunoCoffee dimulai dari sebuah obsesi sederhana — menciptakan kopi terbaik di kota. Apa yang dimulai sebagai sebuah usaha kecil telah berkembang menjadi destinasi favorit bagi ribuan penggemar kopi. Tim kami terdiri dari barista bersertifikat, coffee enthusiast, dan hospitality expert yang bekerja sama untuk memberikan pengalaman yang tak terlupakan.
                </p>
                <p>
                    Kami terus belajar dan berkembang, mengikuti tren global dalam industri kopi sambil tetap mempertahankan sentuhan lokal yang membuat kami unik. Setiap hari, kami bekerja keras untuk memastikan bahwa Anda mendapatkan cangkir kopi terbaik yang Anda butuhkan untuk menjalani hari dengan semangat.
                </p>
            </section>

            <section class="about-section">
                <h2>Hubungi Kami</h2>
                <div class="contact-info">
                    <div class="contact-item">
                        <span class="contact-label">📍 Alamat</span>
                        <p>Jl. Tamansari No.20 Tasikmalaya</p>
                    </div>
                    <div class="contact-item">
                        <span class="contact-label">📞 Telepon</span>
                        <p>+62 21 234 567 89</p>
                    </div>
                    <div class="contact-item">
                        <span class="contact-label">📧 Email</span>
                        <p>hello@junocoffee.id</p>
                    </div>
                    <div class="contact-item">
                        <span class="contact-label">⏰ Jam Operasional</span>
                        <p>Senin - Jumat: 07:00 - 21:00<br>Sabtu - Minggu: 08:00 - 22:00</p>
                    </div>
                </div>
            </section>

            <section class="about-cta">
                <h2>Kunjungi Kami Hari Ini</h2>
                <p>Rasakan pengalaman kopi yang berbeda di JunoCoffee. Kami menantikan kedatangan Anda!</p>
                <a href="index.php" class="btn btn-primary">Lihat Menu Kami</a>
            </section>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 JunoCoffe.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
