# 🏠 KostEase - Sistem Informasi Manajemen Kost

<p align="center">
  <img src="assets/img/logo.png" width="120">
</p>

<h3 align="center">
Aplikasi Web Manajemen Kost Berbasis PHP Native & MySQL
</h3>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-Native-777BB4?style=for-the-badge&logo=php">
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql">
  <img src="https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap">
  <img src="https://img.shields.io/badge/XAMPP-Server-FB7A24?style=for-the-badge&logo=xampp">
</p>

---

## 📌 Tentang Project

**KostEase** merupakan aplikasi berbasis web yang dibuat untuk membantu proses pengelolaan informasi kost secara digital.

Aplikasi ini menyediakan fitur pengelolaan data kamar, penghuni, pembayaran, dan laporan sehingga administrator dapat melakukan monitoring serta pengolahan data kost dengan lebih mudah, cepat, dan terstruktur.

Project ini dibuat sebagai implementasi mata kuliah **Pemrograman Web**.

---

# ✨ Tampilan Aplikasi

## 🔐 Halaman Login

<p align="center">
  <img src="assets/screenshot/login.png" width="800">
</p>

Halaman login digunakan oleh administrator untuk masuk ke sistem dengan autentikasi username dan password.

---

## 📊 Dashboard Administrator

<p align="center">
  <img src="assets/screenshot/dashboard.png" width="800">
</p>

Dashboard menampilkan informasi utama mengenai pengelolaan kost seperti jumlah kamar, penghuni, pembayaran, pendapatan, grafik statistik, dan pembayaran terbaru.

---

# 🚀 Fitur Utama

## 🔑 Authentication

* Login administrator
* Sistem session untuk keamanan akses
* Logout pengguna

## 🏠 Manajemen Kamar

* Menampilkan data kamar
* Menambahkan kamar baru
* Mengubah data kamar
* Menghapus data kamar
* Status kamar (Terisi/Kosong)

## 👥 Manajemen Penghuni

* Menambahkan data penghuni
* Mengubah data penghuni
* Menghapus data penghuni
* Relasi penghuni dengan kamar

## 💳 Manajemen Pembayaran

* Input pembayaran kost
* Monitoring status pembayaran
* Menampilkan pembayaran terbaru
* Perhitungan total pendapatan

## 📄 Laporan

* Menampilkan data pengelolaan kost
* Membantu administrator melakukan monitoring transaksi

---

# 🛠️ Teknologi yang Digunakan

| Teknologi          | Keterangan                 |
| ------------------ | -------------------------- |
| PHP                | Backend Programming        |
| MySQL              | Database Management System |
| Bootstrap 5        | Framework UI               |
| HTML5              | Struktur Website           |
| CSS3               | Styling Website            |
| JavaScript         | Interaksi Website          |
| XAMPP              | Local Server               |
| Visual Studio Code | Code Editor                |

---

# 📂 Struktur Folder

```
KostEase
│
├── assets
│   ├── css
│   ├── img
│   └── screenshot
│
├── auth
│   ├── login.php
│   ├── proses_login.php
│   ├── cek_login.php
│   └── logout.php
│
├── config
│   └── database.php
│
├── includes
│   ├── header.php
│   ├── navbar.php
│   ├── sidebar.php
│   └── footer.php
│
└── pages
    ├── dashboard.php
    ├── kamar.php
    ├── penghuni.php
    ├── pembayaran.php
    └── laporan.php
```

---

# ⚙️ Cara Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/SusiMartini17/UAS_Pemograman-Web-2.git
```

### 2. Pindahkan Folder Project

Letakkan folder:

```
KostEase
```

ke:

```
C:\xampp\htdocs\
```

### 3. Jalankan XAMPP

Aktifkan:

* Apache
* MySQL

### 4. Import Database

Masuk ke:

```
http://localhost/phpmyadmin
```

Kemudian import file:

```
database.sql
```

### 5. Konfigurasi Database

Edit file:

```
config/database.php
```

Sesuaikan:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "kostease";
```

### 6. Jalankan Aplikasi

Buka browser:

```
http://localhost/KostEase/auth/login.php
```

---

# 🔐 Akun Demo

```
Username : susi
Password : Susi123
```

---

# 📊 Dashboard Features

Dashboard menyediakan:

✅ Total kamar
✅ Total penghuni
✅ Total pembayaran
✅ Total pendapatan
✅ Grafik statistik kamar
✅ Data pembayaran terbaru

---

# 👨‍💻 Developer

**Susi Martini**

Program Studi:
**Teknik Informatika**

Universitas Teknologi Bandung

---

# 📌 Project Information

| Informasi    | Detail          |
| ------------ | --------------- |
| Project      | KostEase        |
| Jenis        | Web Application |
| Framework UI | Bootstrap 5     |
| Backend      | PHP Native      |
| Database     | MySQL           |
| Status       | Completed       |

---

⭐ Jika project ini membantu, jangan lupa berikan star pada repository.
