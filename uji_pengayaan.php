<?php
require_once __DIR__ . "/pengayaan.php";

echo "<h2>1. Uji Class Produk (11.A)</h2>";
$produk1 = new Produk("BRG-001", "Buku \"PHP OOP\" & Modular", 50000, 10);
echo "<strong>Sebelum diubah:</strong><br>";
$produk1->tampilkanInfo();

$produk1->ubahHarga(65000);
$produk1->tambahStok(5);
echo "<br><strong>Setelah ubahHarga(65000) dan tambahStok(5):</strong><br>";
$produk1->tampilkanInfo();

echo "<hr><h2>2. Uji Class Artikel &amp; Prepared Statement (11.C)</h2>";

try {
    $artikel = new Artikel();

    $judulUji = "Catatan 'Kutipan' & Karakter Khusus <OOP> \"2026\"";
    $isiUji = "Menguji insert, update, dan delete dengan tanda kutip ' dan simbol & < >.";

    $inserted = $artikel->insert($judulUji, $isiUji);
    echo "<p>Hasil insert: " . ($inserted ? "Berhasil" : "Gagal") . "</p>";

    $semuaArtikel = $artikel->getAll();
    if (!empty($semuaArtikel)) {
        $idTerbaru = (int)$semuaArtikel[0]["id"];

        $updated = $artikel->update(
            $idTerbaru,
            $judulUji . " [Diperbarui]",
            $isiUji . " Update aman dengan prepared statement."
        );
        echo "<p>Hasil update ID #{$idTerbaru}: " . ($updated ? "Berhasil" : "Gagal") . "</p>";

        $dataSetelahUpdate = $artikel->getAll();
        echo "<h3>Data Artikel Saat Ini:</h3><ul>";
        foreach ($dataSetelahUpdate as $row) {
            echo "<li>#" . (int)$row["id"] . " — <strong>"
                . htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8")
                . "</strong>: "
                . htmlspecialchars($row["isi"], ENT_QUOTES, "UTF-8")
                . "</li>";
        }
        echo "</ul>";

        $deleted = $artikel->delete($idTerbaru);
        echo "<p>Hasil delete ID #{$idTerbaru}: " . ($deleted ? "Berhasil" : "Gagal") . "</p>";
    }

    $artikel->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "<p style='color: #b00020;'>Terjadi kesalahan saat menguji class Artikel. Pastikan tabel <code>artikel</code> sudah dibuat pada database <code>latihan_oop</code>.</p>";
}