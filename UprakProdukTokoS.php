<?php
// Class Produk untuk merepresentasikan data barang nya
class Produk {
    public $nama;
    public $harga;
    public $stok;

    // Constructor untuk mengisi nilai awal saat objek dibuat
    public function __construct($nama, $harga, $stok) {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }
}

// Class Toko untuk mengelola kumpulan produk
class Toko {
    private $daftarProduk = [];

    // Constructor: inisialisasi data awal (3 produk)
    public function __construct() {
        $this->daftarProduk[] = new Produk("Laptop", 7000000, 5);
        $this->daftarProduk[] = new Produk("Mouse", 150000, 10);
        $this->daftarProduk[] = new Produk("Keyboard", 300000, 7);
    }

    // Method untuk menampilkan semua data produk
    public function tampilkanProduk() {
        echo "\n=== DATA PRODUK ===\n";
        echo "No | Nama | Harga | Stok\n";

        // Perulangan untuk menampilkan setiap produk
        foreach ($this->daftarProduk as $index => $produk) {
            echo ($index+1) . " | $produk->nama | $produk->harga | $produk->stok\n";
        }
    }

    // Method untuk menambahkan produk baru
    public function tambahProduk($nama, $harga, $stok) {
        $this->daftarProduk[] = new Produk($nama, $harga, $stok);
        echo "Produk berhasil ditambahkan!\n";
    }

    // Method untuk mengupdate data produk berdasarkan index
    public function updateProduk($index, $nama, $harga, $stok) {
        // Cek apakah index produk tersedia
        if (isset($this->daftarProduk[$index])) {
            // Update data produk
            $this->daftarProduk[$index]->nama = $nama;
            $this->daftarProduk[$index]->harga = $harga;
            $this->daftarProduk[$index]->stok = $stok;
            echo "Produk berhasil diupdate!\n";
        } else {
            // Jika index tidak ditemukan
            echo "Produk tidak ditemukan!\n";
        }
    }

    // Method untuk menghapus produk berdasarkan index
    public function hapusProduk($index) {
        // Cek apakah produk ada
        if (isset($this->daftarProduk[$index])) {
            unset($this->daftarProduk[$index]); // hapus data
            $this->daftarProduk = array_values($this->daftarProduk); // reset index array
            echo "Produk berhasil dihapus!\n";
        } else {
            echo "Produk tidak ditemukan!\n";
        }
    }
}

// Program Utama
// Membuat objek dari class Toko
$toko = new Toko();

// Perulangan menu (do-while)
do {
    echo "\n===== MENU TOKO =====\n";
    echo "1. Tampilkan Data Produk\n";
    echo "2. Tambah Produk\n";
    echo "3. Update Produk\n";
    echo "4. Hapus Produk\n";
    echo "5. Keluar\n";
    echo "Pilih menu: ";

    // Input pilihan user dari terminal
    $pilih = trim(fgets(STDIN));

    // Percabangan berdasarkan pilihan menu
    switch ($pilih) {
        case 1:
            // Menampilkan semua produk
            $toko->tampilkanProduk();
            break;

        case 2:
            // Input data produk baru
            echo "Nama Produk: ";
            $nama = trim(fgets(STDIN));

            echo "Harga: ";
            $harga = trim(fgets(STDIN));

            echo "Stok: ";
            $stok = trim(fgets(STDIN));

            // Menambahkan produk ke daftar
            $toko->tambahProduk($nama, $harga, $stok);
            break;

        case 3:
            // Menampilkan produk sebelum update
            $toko->tampilkanProduk();

            echo "Pilih nomor produk: ";
            $index = trim(fgets(STDIN)) - 1; // dikurangi 1 karena index array mulai dari 0

            // Input data baru
            echo "Nama baru: ";
            $nama = trim(fgets(STDIN));

            echo "Harga baru: ";
            $harga = trim(fgets(STDIN));

            echo "Stok baru: ";
            $stok = trim(fgets(STDIN));

            // Proses update
            $toko->updateProduk($index, $nama, $harga, $stok);
            break;

        case 4:
            // Menampilkan produk sebelum dihapus
            $toko->tampilkanProduk();

            echo "Pilih nomor produk: ";
            $index = trim(fgets(STDIN)) - 1;

            // Proses hapus
            $toko->hapusProduk($index);
            break;

        case 5:
            // Keluar dari program
            echo "Keluar program...\n";
            break;

        default:
            // Jika input tidak sesuai menu
            echo "Menu tidak valid!\n";
    }

// Perulangan akan berhenti jika user pilih 5
} while ($pilih != 5);

?>