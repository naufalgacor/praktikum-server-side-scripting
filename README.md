# ☕ CoffeeHub - Website Coffee Shop dengan PHP

Website Coffee Shop yang memiliki fitur CRUD lengkap dengan tema gelap dan putih yang elegan.

## 📋 Fitur

✅ **Create (Buat)** - Tambah menu kopi baru
✅ **Read (Baca)** - Tampilkan daftar menu dengan filter dan sort
✅ **Update (Ubah)** - Edit informasi menu yang sudah ada
✅ **Delete (Hapus)** - Hapus menu dari daftar

📌 **Fitur Tambahan:**
- Filter berdasarkan kategori (Kopi, Teh, Coklat, Minuman Dingin, Snack, Kue)
- Sort berdasarkan nama, harga, atau terbaru ditambahkan
- Tema gelap dengan warna putih yang nyaman di mata
- Responsif untuk desktop dan mobile
- Database SQLite (tidak perlu konfigurasi MySQL)
- Validasi form di server-side
- Toast notification untuk feedback user

## 🛠️ Persyaratan

- **PHP** 7.4 atau lebih tinggi
- **SQLite3** extension (biasanya sudah built-in)
- **Web Server** (Apache, Nginx, atau PHP Built-in Server)

## 📦 Struktur Folder

```
server-side-scripting/
├── index.php              # Halaman utama (READ/LIST)
├── create.php             # Halaman tambah menu (CREATE)
├── edit.php               # Halaman edit menu (UPDATE)
├── delete.php             # Proses hapus menu (DELETE)
├── css/
│   └── style.css          # Styling tema gelap & putih
├── js/
│   └── script.js          # JavaScript interativitas
├── includes/
│   └── config.php         # Konfigurasi database
└── db.sqlite              # Database SQLite (auto-dibuat)
```

## 🚀 Cara Menggunakan

### 1. Setup Pertama Kali
```bash
# Buka terminal di folder project
cd server-side-scripting

# Jalankan PHP Built-in Server
php -S localhost:8000
```

### 2. Akses Website
```
http://localhost:8000
```

### 3. Menggunakan CRUD

#### ➕ Tambah Menu
1. Klik tombol "Tambah Menu Baru"
2. Isi form dengan detail menu:
   - Nama Menu
   - Kategori
   - Deskripsi
   - Harga
3. Klik "Simpan Menu"

#### 📖 Lihat Menu (dengan Filter & Sort)
1. Di halaman utama bisa melihat semua menu
2. Filter berdasarkan kategori
3. Sort berdasarkan nama, harga, atau terbaru
4. Setiap menu ditampilkan dalam card yang menarik

#### ✏️ Edit Menu
1. Klik tombol "Edit" pada menu yang ingin diubah
2. Ubah informasi yang diperlukan
3. Klik "Simpan Perubahan"

#### 🗑️ Hapus Menu
1. Klik tombol "Hapus" pada menu
2. Konfirmasi penghapusan
3. Menu akan dihapus dari database

## 🎨 Tema Warna

| Elemen | Warna | Hex |
|--------|-------|-----|
| Background Utama | Gelap | #1a1a1a |
| Background Sekunder | Gelap (lebih terang) | #2d2d2d |
| Teks Utama | Putih | #f5f5f5 |
| Aksen Kopi | Coklat Muda | #d4a574 |
| Tombol Danger | Merah | #ff6b6b |

## 📱 Responsive Design

Website sudah responsive dan bisa diakses dari:
- 💻 Desktop
- 📱 Tablet
- 📲 Mobile Phone

## 🔐 Keamanan

- Menggunakan **Prepared Statements** untuk mencegah SQL Injection
- **HTML Escape** untuk mencegah XSS
- Validasi input di server-side
- Database SQLite yang aman

## 📝 Kategori Menu Standar

1. ☕ Kopi
2. 🍵 Teh
3. 🍫 Coklat
4. 🧊 Minuman Dingin
5. 🥐 Snack
6. 🎂 Kue

## 🆘 Troubleshooting

### Error: "Database Error"
- Pastikan folder memiliki permission write
- Cek apakah SQLite3 extension terinstall

### Menu tidak tampil
- Refresh halaman
- Cek apakah database sudah dibuat (file `db.sqlite` ada)

### PHP Built-in Server error
- Cek apakah port 8000 sudah terpakai
- Gunakan port lain: `php -S localhost:8001`

## 👨‍💻 Dibuat dengan

- **PHP** - Backend scripting
- **SQLite** - Database
- **CSS3** - Styling
- **JavaScript** - Interaktivitas
- **HTML5** - Struktur

## 📄 Lisensi

Bebas digunakan untuk keperluan pendidikan dan komersial.

---

**Selamat menggunakan CoffeeHub! ☕✨**
