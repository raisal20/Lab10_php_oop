<?php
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