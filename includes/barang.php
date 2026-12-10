
<?php

class Barang {

    // Property menggunakan encapsulation
    private $id;
    private $nama;
    private $kategori;
    private $hargaBeli;
    private $hargaJual;
    private $stok;

    // Constructor
    public function __construct(
        $id,
        $nama,
        $kategori,
        $hargaBeli,
        $hargaJual,
        $stok
    ) {
        $this->id = $id;
        $this->nama = $nama;
        $this->kategori = $kategori;
        $this->hargaBeli = $hargaBeli;
        $this->hargaJual = $hargaJual;
        $this->stok = $stok;
    }

    // Method untuk mendapatkan data
    public function getId() {
        return $this->id;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getKategori() {
        return $this->kategori;
    }

    public function getHargaBeli() {
        return $this->hargaBeli;
    }

    public function getHargaJual() {
        return $this->hargaJual;
    }

    public function getStok() {
        return $this->stok;
    }

    // Method untuk mengubah data barang
    public function updateBarang(
        $nama,
        $kategori,
        $hargaBeli,
        $hargaJual,
        $stok
    ) {
        $this->nama = $nama;
        $this->kategori = $kategori;
        $this->hargaBeli = $hargaBeli;
        $this->hargaJual = $hargaJual;
        $this->stok = $stok;
    }

}
?>
