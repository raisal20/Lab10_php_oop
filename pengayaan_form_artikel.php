<?php
require_once __DIR__ . "/class/Database.php";

class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok = 0)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = max(0, (int)$harga);
        $this->stok = max(0, (int)$stok);
    }

    public function ubahHarga($hargaBaru)
    {
        $this->harga = max(0, (int)$hargaBaru);
    }

    public function tambahStok($jumlah)
    {
        $this->stok = max(0, $this->stok + (int)$jumlah);
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . (int)$this->stok . "<br>";
    }
}

class Artikel extends Database
{
    public function getAll()
    {
        $result = $this->conn->query("SELECT id, judul, isi FROM artikel ORDER BY id DESC");
        if (!$result) {
            return [];
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insert($judul, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, isi) VALUES (?, ?)");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("ss", $judul, $isi);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function update($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("ssi", $judul, $isi, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}

function ePengayaan($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$errors = [];
$pesanSukses = "";
$inputData = [
    "judul" => "",
    "kategori" => "Umum",
    "status" => "draft",
    "tag" => [],
    "isi" => ""
];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit_artikel"])) {
    $inputData["judul"] = trim($_POST["judul"] ?? "");
    $inputData["kategori"] = trim($_POST["kategori"] ?? "Umum");
    $inputData["status"] = trim($_POST["status"] ?? "draft");
    $inputData["tag"] = is_array($_POST["tag"] ?? null) ? $_POST["tag"] : [];
    $inputData["isi"] = trim($_POST["isi"] ?? "");

    if ($inputData["judul"] === "") {
        $errors[] = "Judul artikel wajib diisi.";
    }
    if ($inputData["kategori"] === "") {
        $errors[] = "Kategori wajib dipilih.";
    }
    if ($inputData["isi"] === "") {
        $errors[] = "Isi artikel wajib diisi.";
    }

    if (empty($errors)) {
        $pesanSukses = "Validasi berhasil. Artikel siap diproses.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan Pengayaan - Form Artikel</title>
</head>
<body>
    <h2>Form Artikel (Latihan Pengayaan 11.B)</h2>

    <?php if (!empty($errors)): ?>
        <div style="color: #b00020;">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= ePengayaan($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php elseif ($pesanSukses !== ""): ?>
        <p style="color: #1b5e20;"><strong><?= ePengayaan($pesanSukses) ?></strong></p>
        <p>
            Judul: <?= ePengayaan($inputData["judul"]) ?><br>
            Kategori: <?= ePengayaan($inputData["kategori"]) ?><br>
            Status: <?= ePengayaan($inputData["status"]) ?><br>
            Tag: <?= ePengayaan(implode(", ", $inputData["tag"])) ?><br>
            Isi: <?= nl2br(ePengayaan($inputData["isi"])) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">
        <p>
            <label for="judul">Judul</label><br>
            <input type="text" id="judul" name="judul" value="<?= ePengayaan($inputData["judul"]) ?>">
        </p>

        <p>
            <label for="kategori">Kategori</label><br>
            <select id="kategori" name="kategori">
                <?php foreach (["Umum", "OOP", "Database", "Routing"] as $kat): ?>
                    <option value="<?= ePengayaan($kat) ?>" <?= $inputData["kategori"] === $kat ? "selected" : "" ?>>
                        <?= ePengayaan($kat) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label>Status</label><br>
            <?php foreach (["draft" => "Draft", "publish" => "Publish"] as $val => $label): ?>
                <label>
                    <input type="radio" name="status" value="<?= ePengayaan($val) ?>" <?= $inputData["status"] === $val ? "checked" : "" ?>>
                    <?= ePengayaan($label) ?>
                </label>
            <?php endforeach; ?>
        </p>

        <p>
            <label>Tag</label><br>
            <?php foreach (["PHP", "MySQL", "OOP", "Routing"] as $tg): ?>
                <label>
                    <input type="checkbox" name="tag[]" value="<?= ePengayaan($tg) ?>" <?= in_array($tg, $inputData["tag"], true) ? "checked" : "" ?>>
                    <?= ePengayaan($tg) ?>
                </label>
            <?php endforeach; ?>
        </p>

        <p>
            <label for="isi">Isi</label><br>
            <textarea id="isi" name="isi" rows="4" cols="40"><?= ePengayaan($inputData["isi"]) ?></textarea>
        </p>

        <button type="submit" name="submit_artikel">Simpan Artikel</button>
    </form>
</body>
</html>