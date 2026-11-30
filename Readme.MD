# Praktikum 10 — PHP OOP dan Framework Modular

**Mata Kuliah:** Pemrograman Web  
**Topik:** Class, Object, Class Library, Form, Database, dan Routing  
**Nama:** Raisyal Fauzi Ghazali  
**NIM:** 312510279  
**Kelas:** I251C  
**Program Studi:** Teknik Informatika — Fakultas Teknik  
**Universitas Pelita Bangsa — 2026**

---

## 1. Deskripsi Praktikum

Praktikum ini mengimplementasikan Object-Oriented Programming (OOP) dan struktur aplikasi PHP modular. Tahapan pengerjaan meliputi pembuatan class dan object, class library `Form` dan `Database`, penggunaan database MySQL, operasi CRUD, serta routing dengan front controller, whitelist route, template bersama, dan halaman 404. Latihan pengayaan mencakup class `Produk`, validasi form artikel, penyimpanan artikel menggunakan prepared statement, dan modul kategori.

### Tujuan

- Memahami class, object, property, method, constructor, `$this`, dan visibility (`public`, `private`, `protected`).
- Membuat class library Form untuk membangkitkan elemen form HTML.
- Membuat class Database menggunakan MySQLi dan prepared statement.
- Menata aplikasi menjadi folder `class`, `module`, dan `template`.
- Memahami front controller, `PATH_INFO`, rewrite URL, dan whitelist route.
- Menerapkan validasi input, retensi input saat validasi gagal, serta CRUD data.

## 2. Perangkat dan Prasyarat

- XAMPP atau Laragon (Apache, PHP, MySQL/MariaDB)
- Visual Studio Code
- Browser (Chrome, Firefox, atau lainnya)
- phpMyAdmin
- Dasar PHP, HTML, form, array, percabangan, perulangan, dan SQL

Pastikan Apache dan MySQL dapat dijalankan dari control panel XAMPP/Laragon.

## 3. Membuat Folder Proyek

1. Jalankan Apache dan MySQL.
2. Buka folder web root. Untuk XAMPP biasanya `C:\xampp\htdocs`; untuk Laragon biasanya `C:\laragon\www`.
3. Buat folder `Lab10Web`.
4. Di dalam `Lab10Web`, buat folder `lab10_php_oop`.
5. Buka folder `Lab10Web` menggunakan VS Code.
6. Buat struktur folder dan file berikut (buat folder/file sesuai urutan agar mudah diikuti).

```text
Lab10Web/
├── README.md
└── lab10_php_oop/
    ├── .htaccess
    ├── config.php
    ├── index.php
    ├── mobil.php
    ├── form_input.php
    ├── pengayaan.php
    ├── uji_pengayaan.php
    ├── class/
    │   ├── Database.php
    │   ├── Form.php
    │   ├── Produk.php
    │   └── Artikel.php
    ├── module/
    │   ├── artikel/
    │   │   ├── index.php
    │   │   ├── tambah.php
    │   │   └── ubah.php
    │   └── kategori/
    │       ├── index.php
    │       ├── tambah.php
    │       └── ubah.php
    └── template/
        ├── header.php
        ├── sidebar.php
        └── footer.php
```

> **Catatan:** Jika menggunakan Laragon/XAMPP, pastikan folder proyek diletakkan di web root agar bisa diakses melalui browser.

## 4. Membuat Database

### 4.1 Membuat database melalui phpMyAdmin

1. Buka `http://localhost/phpmyadmin`.
2. Pilih tab **SQL**.
3. Jalankan query berikut:

```sql
CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL
);
```

4. Klik **Go/Kirim** untuk menjalankan query.
5. Pastikan database `latihan_oop` dan tabel `users`, `artikel`, serta `kategori` sudah muncul.

### 4.2 Konfigurasi koneksi — `config.php`

Buat file `config.php` di folder `lab10_php_oop`, lalu masukkan:

```php
<?php
$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan_oop"
];
```

Sesuaikan username/password MySQL jika konfigurasi komputer berbeda.

## 5. Praktik Dasar OOP: Class dan Object

### 5.1 Membuat class Mobil — `mobil.php`

Buat file `mobil.php` dan tulis kode berikut:

```php
<?php
class Mobil
{
    public $warna;
    public $merek;

    public function __construct($merek, $warna)
    {
        $this->merek = $merek;
        $this->warna = $warna;
    }

    public function tampilkanInfo()
    {
        return "Mobil {$this->merek} berwarna {$this->warna}";
    }
}


$mobilA = new Mobil("Toyota", "Merah");
$mobilB = new Mobil("Honda", "Hitam");

// Mengubah warna object mobilA tidak mengubah object mobilB.
$mobilA->warna = "Biru";

echo $mobilA->tampilkanInfo() . "<br>";
echo $mobilB->tampilkanInfo();
```

### 5.2 Menjalankan

1. Simpan file.
2. Buka browser dan akses `http://localhost/Lab10Web/lab10_php_oop/mobil.php`.
3. Periksa bahwa kedua object menampilkan informasi mobil dengan warna berbeda.
4. Amati bahwa perubahan property pada `$mobilA` tidak mengubah `$mobilB`.

## 6. Class Library Form

### 6.1 Membuat class Form — `class/Form.php`

Class ini digunakan untuk membangun field form secara reusable.

```php
<?php
class Form
{
    private $ action;
    private $fields = [];
    private $submit = "Submit";

    public function __construct($action = "", $submit = "Submit")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [])
    {
        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }


    public function displayForm($values = [])
    {
        echo '<form method="post" action="' . $this->e($this->action) . '">';
        foreach ($this->fields as $field) {
        $name = $field["name"];
        $label = $field["label"];
        $type = $field["type"];
        $options = $field["options"];
        $value = $values[$name] ?? "";

        echo '<div style="margin-bottom:12px">';
        echo '<label>' . $this->e($label) . '</label><br>';

        if ($type === "textarea") {
            echo '<textarea name="' . $this->e($name) . '">' . $this->e($value) . '</textarea>';
        } elseif ($type === "select") {
            echo '<select name="' . $this->e($name) . '">';
            foreach ($options as $optionValue => $optionLabel) {
                $selected = ((string)$value === (string)$optionValue) ? " selected" : "";
                echo '<option value="' . $this->e($optionValue) . '"' . $selected . '>' . $this->e($optionLabel) . '</option>';
            }
            echo '</select>';
        } elseif ($type === "radio" || $type === "checkbox") {
            foreach ($options as $optionValue => $optionLabel) {
                $checked = ($type === "radio")
                    ? ((string)$value === (string)$optionValue)
                    : (is_array($value) && in_array((string)$optionValue, $value, true));
                echo '<label><input type="' . $type . '" name="' . $this->e($name) . ($type === "checkbox" ? '[]' : '') . '" value="' . $this->e($optionValue) . '"' . ($checked ? ' checked' : '') . '> ' . $this->e($optionLabel) . '</label> ';
            }
        } else {
            echo '<input type="' . $this->e($type) . '" name="' . $this->e($name) . '" value="' . $this->e($value) . '">';
        }
        echo '</div>';
        }
        echo '<button type="submit">' . $this->e($this->submit) . '</button>';
        echo '</form>';
    }
}
```

### 6.2 Menguji Form — `form_input.php`

```php
<?php
require_once __DIR__ . "/class/Form.php";
$form = new Form("", "Kirim Form");
$form->addField("nama", "Nama", "text");
$form->addField("password", "Password", "password");
$form->addField("alamat", "Alamat", "textarea");
$form->addField("jenis", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"]);
$form->addField("kota", "Kota", "select", ["" => "-- Pilih --", "Bekasi" => "Bekasi", "Jakarta" => "Jakarta"]);
$form->addField("hobi", "Hobi", "checkbox", ["coding" => "Coding", "game" => "Game", "musik" => "Musik"]);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Library</title></head>
<body>
<h1>Pengujian Class Form</h1>
<?php $form->displayForm($_POST); ?>
<?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
<h3>Data yang dikirim</h3><pre><?php print_r($_POST); ?></pre>
<?php endif; ?>
</body>
</html>
```

### 6.3 Menjalankan form

1. Akses `http://localhost/Lab10Web/lab10_php_oop/form_input.php`.
2. Coba input text, password, textarea, radio, select, dan checkbox.
3. Submit dan periksa data yang diterima.

## 7. Class Database dan Prepared Statement

### 7.1 Membuat class — `class/Database.php`

```php
<?php
class Database
{
    private $conn;

    public function __construct($config)
    {
        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );
        if ($this->conn->connect_error) {
            die("Koneksi database gagal: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql, $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Query gagal dipersiapkan: " . $this->conn->error);
        }
        if ($params) {
            $types = "";
            foreach ($params as $param) {
                if (is_int($param)) $types .= "i";
                elseif (is_float($param)) $types .= "d";
                else $types .= "s";
            }
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result) {
            $data = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return $data;
        }
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected;
    }

    public function getConnection()
    {
        return $this->conn;
    }
}
```

### 7.2 Pengujian koneksi database

Buat sementara file `cek_database.php` di folder proyek (file ini boleh dihapus setelah berhasil diuji):

```php
<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
$db = new Database($config);
echo "Koneksi database berhasil.";
```

Akses `http://localhost/Lab10Web/lab10_php_oop/cek_database.php`. Jika tulisan berhasil muncul, koneksi sudah berjalan.

## 8. Class Produk (Pengayaan)

Buat `class/Produk.php`:

```php
<?php
class Produk
{
    private $nama;
    private $harga;
    private $stok;

    public function __construct($nama, $harga, $stok = 0)
    {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) $this->harga = $hargaBaru;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) $this->stok += $jumlah;
    }

    public function tampilkanInfo()
    {
        return "Produk: {$this->nama} | Harga: Rp" . number_format($this->harga, 0, ",", ".") . " | Stok: {$this->stok}";
    }
}
```

## 9. Class Artikel untuk Operasi CRUD

Buat `class/Artikel.php`. Class ini memanfaatkan class Database agar query menggunakan prepared statement.

```php
<?php
class Artikel
{
    private $db;
    public function __construct(Database $db) { $this->db = $db; }
    public function getAll() { return $this->db->query("SELECT * FROM artikel ORDER BY id DESC"); }
    public function getById($id) { return $this->db->query("SELECT * FROM artikel WHERE id = ?", [(int)$id]); }
    public function insert($judul, $isi) { return $this->db->query("INSERT INTO artikel (judul, isi) VALUES (?, ?)", [$judul, $isi]); }
    public function update($id, $judul, $isi) { return $this->db->query("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?", [$judul, $isi, (int)$id]); }
    public function delete($id) { return $this->db->query("DELETE FROM artikel WHERE id = ?", [(int)$id]); }
}
```

## 10. Pengayaan Form Artikel dan Validasi Server-Side

Buat `pengayaan.php` untuk contoh validasi form. Form mempertahankan nilai input apabila validasi belum berhasil.

```php
<?php
$judul = trim($_POST["judul"] ?? "");
$isi = trim($_POST["isi"] ?? "");
$error = "";
$berhasil = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($judul === "" || $isi === "") {
        $error = "Judul dan isi artikel wajib diisi.";
    } else {
        $berhasil = "Data form valid. (Contoh validasi; penyimpanan database dilakukan pada modul Artikel.)";
    }
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Form Artikel</title></head><body>
<h1>Form Artikel - Validasi</h1>
<?php if ($error): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<?php if ($berhasil): ?><p style="color:green"><?= htmlspecialchars($berhasil) ?></p><?php endif; ?>
<form method="post">
<label>Judul</label><br>
<input name="judul" value="<?= htmlspecialchars($judul, ENT_QUOTES, 'UTF-8') ?>"><br><br>
<label>Isi Artikel</label><br>
<textarea name="isi"><?= htmlspecialchars($isi, ENT_QUOTES, 'UTF-8') ?></textarea><br><br>
<button type="submit">Kirim</button>
</form>
</body></html>
```

## 11. Uji Pengayaan — `uji_pengayaan.php`

File ini menguji method Produk serta CRUD Artikel. **Perhatian:** skrip ini akan menambahkan, mengubah, dan menghapus data uji pada tabel `artikel`.

```php
<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Produk.php";
require_once __DIR__ . "/class/Artikel.php";

$db = new Database($config);

$produk = new Produk("Contoh Produk", 25000, 5);
$produk->ubahHarga(30000);
$produk->tambahStok(3);
echo $produk->tampilkanInfo() . "<hr>";

$artikel = new Artikel($db);
$judulUji = "Uji tanda khusus 'kutip' \"dua\" & <tag>";
$isiUji = "Pengujian prepared statement untuk tanda kutip (') dan karakter & < >.";

$artikel->insert($judulUji, $isiUji);
echo "Data uji berhasil ditambahkan.<br>";
$rows = $artikel->getAll();
echo "Jumlah artikel saat ini: " . count($rows) . "<br>";

// Ubah dan hapus artikel uji terbaru. ID diperoleh dari data paling baru.
$latest = $artikel->getAll();
if (!empty($latest)) {
    $id = (int)$latest[0]["id"];
    $artikel->update($id, "Judul uji diperbarui", "Isi artikel uji diperbarui.");
    echo "Data uji diperbarui.<br>";
    $artikel->delete($id);
    echo "Data uji dihapus kembali.<br>";
}
```

## 12. Membuat Template Layout

### 12.1 `template/header.php`

```php
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($title ?? "Lab10Web", ENT_QUOTES, "UTF-8") ?></title>
<style>
body { font-family: Arial, sans-serif; margin: 0; background: #f4f5f7; color: #222; }
header { background: #243447; color: white; padding: 18px; }
.container { display: flex; min-height: 80vh; }
.sidebar { width: 210px; padding: 18px; background: #e5e9ef; }
.content { flex: 1; padding: 24px; }
a { display: block; margin: 8px 0; color: #164f86; }
footer { padding: 15px; text-align: center; background: #243447; color: white; }
input, textarea { max-width: 100%; padding: 8px; }
</style>
</head>
<body>
<header><h2>Lab10Web — PHP OOP Modular</h2></header>
<div class="container">
```

### 12.2 `template/sidebar.php`

```php
<aside class="sidebar">
<h3>Menu</h3>
<a href="<?= BASE_URL ?>/artikel/index">Daftar Artikel</a>
<a href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a>
<a href="<?= BASE_URL ?>/kategori/index">Daftar Kategori</a>
<a href="<?= BASE_URL ?>/kategori/tambah">Tambah Kategori</a>
</aside>
<main class="content">
```

### 12.3 `template/footer.php`

```php
</main>
</div>
<footer>Praktikum Pemrograman Web — PHP OOP Modular</footer>
</body>
</html>
```

## 13. Modul Artikel

### 13.1 `module/artikel/index.php`

```php
<?php
require_once __DIR__ . "/../../class/Artikel.php";
$artikelModel = new Artikel($db);
$dataArtikel = $artikelModel->getAll();
?>
<h2>Daftar Artikel</h2>
<p><a href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a></p>
<table border="1" cellpadding="8" cellspacing="0">
<tr><th>ID</th><th>Judul</th><th>Isi</th><th>Aksi</th></tr>
<?php foreach ($dataArtikel as $row): ?>
<tr>
<td><?= (int)$row['id'] ?></td>
<td><?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8') ?></td>
<td><?= nl2br(htmlspecialchars($row['isi'], ENT_QUOTES, 'UTF-8')) ?></td>
<td><a href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$row['id'] ?>">Ubah</a></td>
</tr>
<?php endforeach; ?>
</table>
```

### 13.2 `module/artikel/tambah.php`

```php
<?php
require_once __DIR__ . "/../../class/Artikel.php";
$artikelModel = new Artikel($db);
$error = "";
$judul = trim($_POST['judul'] ?? "");
$isi = trim($_POST['isi'] ?? "");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($judul === "" || $isi === "") {
        $error = "Judul dan isi wajib diisi.";
    } else {
        $artikelModel->insert($judul, $isi);
        header("Location: " . BASE_URL . "/artikel/index");
        exit;
    }
}
?>
<h2>Tambah Artikel</h2>
<?php if ($error): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post">
<label>Judul</label><br><input name="judul" value="<?= htmlspecialchars($judul, ENT_QUOTES, 'UTF-8') ?>"><br><br>
<label>Isi</label><br><textarea name="isi"><?= htmlspecialchars($isi, ENT_QUOTES, 'UTF-8') ?></textarea><br><br>
<button type="submit">Simpan</button>
</form>
```

### 13.3 `module/artikel/ubah.php`

```php
<?php
require_once __DIR__ . "/../../class/Artikel.php";
$artikelModel = new Artikel($db);
$id = (int)($_GET['id'] ?? 0);
$rows = $artikelModel->getById($id);
if (!$rows) { echo "Artikel tidak ditemukan."; return; }
$judul = $rows[0]['judul'];
$isi = $rows[0]['isi'];
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? "");
    $isi = trim($_POST['isi'] ?? "");
    if ($judul === "" || $isi === "") $error = "Judul dan isi wajib diisi.";
    else {
        $artikelModel->update($id, $judul, $isi);
        header("Location: " . BASE_URL . "/artikel/index");
        exit;
    }
}
?>
<h2>Ubah Artikel</h2>
<?php if ($error): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post">
<label>Judul</label><br><input name="judul" value="<?= htmlspecialchars($judul, ENT_QUOTES, 'UTF-8') ?>"><br><br>
<label>Isi</label><br><textarea name="isi"><?= htmlspecialchars($isi, ENT_QUOTES, 'UTF-8') ?></textarea><br><br>
<button type="submit">Simpan Perubahan</button>
</form>
```

## 14. Modul Kategori (Pengayaan)

### 14.1 `module/kategori/index.php`

```php
<?php
$kategori = $db->query("SELECT * FROM kategori ORDER BY id DESC");
?>
<h2>Daftar Kategori</h2>
<p><a href="<?= BASE_URL ?>/kategori/tambah">Tambah Kategori</a></p>
<table border="1" cellpadding="8"><tr><th>ID</th><th>Nama Kategori</th></tr>
<?php foreach ($kategori as $row): ?>
<tr><td><?= (int)$row['id'] ?></td><td><?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?></td></tr>
<?php endforeach; ?>
</table>
```

### 14.2 `module/kategori/tambah.php`

```php
<?php
$error = "";
$nama = trim($_POST['nama'] ?? "");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($nama === "") $error = "Nama kategori harus diisi.";
    else {
        $db->query("INSERT INTO kategori (nama) VALUES (?)", [$nama]);
        header("Location: " . BASE_URL . "/kategori/index");
        exit;
    }
}
?>
<h2>Tambah Kategori</h2>
<?php if ($error): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post"><label>Nama Kategori</label><br>
<input name="nama" value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>"><br><br>
<button type="submit">Simpan</button></form>
```

### 14.3 `module/kategori/ubah.php`

File ini disediakan sebagai bagian struktur latihan. Untuk pengembangan, tambahkan form edit kategori yang mengambil `id` dari URL, memuat data kategori, melakukan validasi, lalu menjalankan prepared statement `UPDATE kategori SET nama = ? WHERE id = ?`.

## 15. Front Controller dan Routing

### 15.1 `index.php`

File `index.php` menjadi titik masuk aplikasi. Router menggunakan daftar route yang diizinkan (whitelist) agar request tidak dapat memanggil file sembarang.

```php
<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
$db = new Database($config);

// Path dasar aplikasi; sesuaikan bila folder proyek berbeda.
$basePath = "/Lab10Web/lab10_php_oop";
$pathInfo = $_SERVER['PATH_INFO'] ?? '/';
$pathInfo = trim($pathInfo, '/');
if ($pathInfo === '') $pathInfo = 'artikel/index';

$routes = [
    'artikel/index' => __DIR__ . '/module/artikel/index.php',
    'artikel/tambah' => __DIR__ . '/module/artikel/tambah.php',
    'artikel/ubah' => __DIR__ . '/module/artikel/ubah.php',
    'kategori/index' => __DIR__ . '/module/kategori/index.php',
    'kategori/tambah' => __DIR__ . '/module/kategori/tambah.php',
    'kategori/ubah' => __DIR__ . '/module/kategori/ubah.php'
];

define('BASE_URL', $basePath);
$title = "Modul " . htmlspecialchars($pathInfo, ENT_QUOTES, 'UTF-8');
require __DIR__ . '/template/header.php';
require __DIR__ . '/template/sidebar.php';
if (isset($routes[$pathInfo])) {
    require $routes[$pathInfo];
} else {
    http_response_code(404);
    echo '<h2>404 - Modul atau halaman tidak ditemukan.</h2>';
}
require __DIR__ . '/template/footer.php';
```

### 15.2 File `.htaccess`

Buat `.htaccess` di dalam `lab10_php_oop`:

```apache
RewriteEngine On
RewriteBase /Lab10Web/lab10_php_oop/
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php/$1 [L]
```

Jika rewrite belum berfungsi, pastikan Apache mengaktifkan `mod_rewrite` dan konfigurasi direktori mengizinkan `.htaccess` (AllowOverride All). Pada beberapa konfigurasi Apache, PATH_INFO pada format `index.php/path` perlu penyesuaian.

## 16. Menjalankan Aplikasi

1. Pastikan Apache dan MySQL berjalan.
2. Pastikan proyek berada di web root.
3. Pastikan database `latihan_oop` sudah dibuat.
4. Periksa `config.php` sesuai akun MySQL lokal.
5. Buka URL berikut di browser:
   - `http://localhost/Lab10Web/lab10_php_oop/mobil.php`
   - `http://localhost/Lab10Web/lab10_php_oop/form_input.php`
   - `http://localhost/Lab10Web/lab10_php_oop/pengayaan.php`
   - `http://localhost/Lab10Web/lab10_php_oop/uji_pengayaan.php`
   - `http://localhost/Lab10Web/lab10_php_oop/artikel/index`
   - `http://localhost/Lab10Web/lab10_php_oop/artikel/tambah`
   - `http://localhost/Lab10Web/lab10_php_oop/kategori/index`
   - `http://localhost/Lab10Web/lab10_php_oop/kategori/tambah`
6. Navigasikan modul melalui sidebar.
7. Coba URL yang tidak terdaftar, misalnya `/admin/rahasia`, dan pastikan halaman 404 muncul.

## 17. Daftar Pengujian dan Checklist

- [ ] Folder proyek dan struktur subfolder sudah dibuat.
- [ ] Database `latihan_oop` berhasil dibuat.
- [ ] Tabel `users`, `artikel`, dan `kategori` terlihat di phpMyAdmin.
- [ ] `config.php` berisi konfigurasi database yang sesuai.
- [ ] `mobil.php` menampilkan dua object mobil dan menunjukkan sifat object independen.
- [ ] `form_input.php` menampilkan field text, password, textarea, radio, select, dan checkbox.
- [ ] Koneksi class Database berhasil.
- [ ] Class Produk berhasil mengubah harga, menambah stok, dan menampilkan info.
- [ ] Form artikel menolak data kosong dan mempertahankan input ketika validasi gagal.
- [ ] CRUD artikel menggunakan prepared statement dapat dijalankan.
- [ ] Input artikel berisi karakter `'`, `"`, `&`, `<`, dan `>` tidak merusak query.
- [ ] Daftar artikel, tambah artikel, dan ubah artikel dapat dibuka.
- [ ] Modul kategori dapat menampilkan dan menambah kategori.
- [ ] Sidebar, header, dan footer muncul pada halaman modular.
- [ ] Route tidak valid mengembalikan 404.

## 18. Screenshot yang Perlu Dikumpulkan

Masukkan screenshot ke laporan praktikum sesuai ketentuan pengumpulan:

1. Struktur folder proyek `Lab10Web/lab10_php_oop` di VS Code.
2. Hasil halaman `mobil.php` (class dan object).
3. Hasil halaman `form_input.php` (semua jenis field Form).
4. Database `latihan_oop` dan tabel `users` serta `artikel` (tampilan phpMyAdmin).
5. Tampilan layout header, sidebar, dan footer.
6. Daftar artikel dan form tambah/ubah artikel.
7. Daftar kategori dan form tambah kategori.
8. Hasil uji CRUD serta output `uji_pengayaan.php`.
9. Tampilan halaman 404 ketika membuka route tidak valid.

## 19. Kendala yang Umum Terjadi

| Kendala                         | Penyebab / Solusi                                                                                                           |
| ------------------------------- | --------------------------------------------------------------------------------------------------------------------------- |
| Database tidak bisa tersambung  | Periksa MySQL aktif, nama database, user/password pada `config.php`.                                                        |
| Tabel tidak ditemukan           | Pastikan query SQL pada bagian database sudah dijalankan di database `latihan_oop`.                                         |
| URL modular menghasilkan 404    | Periksa `.htaccess`, `mod_rewrite`, `RewriteBase`, dan whitelist route di `index.php`.                                      |
| URL rewrite tidak berjalan      | Aktifkan `mod_rewrite` dan izinkan `AllowOverride All` di konfigurasi Apache. Restart Apache setelah perubahan.             |
| Form tidak mempertahankan input | Pastikan value form diambil dari `$_POST` dan ditampilkan menggunakan `htmlspecialchars`.                                   |
| Error query / bind parameter    | Pastikan jumlah placeholder `?` sama dengan jumlah parameter yang dikirim.                                                  |
| Halaman blank/error PHP         | Periksa pesan error PHP dan path `require_once`; gunakan `__DIR__` untuk path file.                                         |
| Data uji tertinggal             | Periksa tabel artikel setelah menjalankan script uji. Script pengujian sebaiknya memakai data uji dan menghapusnya kembali. |

## 20. Pertanyaan Pemahaman

**1. Apa yang dimaksud class dan object?**  
Class adalah rancangan yang menentukan property dan method, sedangkan object adalah instance yang dibuat dari class tersebut.

**2. Apa fungsi constructor?**  
`__construct()` dijalankan otomatis ketika object dibuat, biasanya untuk mengisi nilai awal property atau menyiapkan koneksi.

**3. Apa perbedaan public, private, dan protected?**  
`public` bisa diakses dari luar class; `private` hanya di dalam class yang mendefinisikannya; `protected` dapat diakses di class tersebut dan class turunannya.

**4. Apa fungsi `$this`?**  
Merujuk pada object yang sedang menjalankan method.

**5. Mengapa class library tidak langsung menampilkan halaman?**  
Class library berisi definisi class dan method reusable. Output halaman dibuat oleh file yang menggunakan class tersebut.

**6. Bagaimana cara menggunakan class Form?**  
Memanggil file class, membuat object Form, menambahkan field dengan `addField()`, kemudian menampilkan form melalui `displayForm()`.

**7. Apa tugas class Database?**  
Mengelola koneksi MySQL dan menjalankan query, termasuk query dengan prepared statement.

**8. Mengapa konfigurasi database dipisah?**  
Agar konfigurasi host, username, password, dan nama database dapat diubah tanpa mengubah logika aplikasi.

**9. Apa perbedaan module dan template?**  
Module berisi fitur/domain aplikasi (misalnya artikel dan kategori), sedangkan template berisi layout yang digunakan bersama.

**10. Apa fungsi front controller?**  
Menjadi satu pintu masuk request, memuat kebutuhan aplikasi, memetakan route, menampilkan modul, dan mengatur respons 404.

**11. Apa fungsi `.htaccess`?**  
Mengatur URL rewrite agar alamat modul dapat diarahkan ke front controller tanpa menuliskan `index.php` secara langsung.

**12. Mengapa menggunakan whitelist route?**  
Agar hanya route yang didaftarkan dapat diakses, menghindari pemanggilan file/path yang tidak diizinkan.

**13. Apa risiko SQL Injection dan bagaimana prepared statement membantu?**  
SQL Injection terjadi ketika input pengguna dapat memengaruhi struktur query SQL. Prepared statement memisahkan query dan parameter sehingga input diperlakukan sebagai data.

**14. Bagaimana alur request modular?**  
Browser mengirim request → Apache memproses rewrite → `index.php` membaca path → router mencocokkan whitelist → template dimuat → module diproses → HTML dikirim ke browser.

## 21. Kesimpulan

Praktikum 10 memperkenalkan penerapan OOP dan arsitektur modular pada PHP. Class dan object membantu menyusun kode berbasis objek, class library Form dan Database membuat fungsi dapat digunakan kembali, sedangkan prepared statement membantu keamanan query. Pemisahan module dan template membuat proyek lebih rapi, dan front controller dengan whitelist route mengatur navigasi serta menangani halaman yang tidak tersedia. Latihan pengayaan memperkuat pemahaman melalui class Produk, validasi form, CRUD Artikel, dan modul Kategori.

---

**Akhir Praktikum 10 — PHP OOP dan Framework Modular**
