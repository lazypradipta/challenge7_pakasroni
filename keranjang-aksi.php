<?php
require_once __DIR__ . '/awal.php';
wajibLogin();

// Hanya menerima POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    pindahKe("keranjang.php");
}

$aksi = $_POST["aksi"] ?? "";
$id   = (int) ($_POST["id"] ?? 0);

// Struktur session: $_SESSION["keranjang"][id_produk] = jumlah
$_SESSION["keranjang"] = $_SESSION["keranjang"] ?? [];

// Untuk aksi yang butuh id, pastikan produknya ada
if (in_array($aksi, ["tambah", "kurang", "hapus"], true) && !isset($produk[$id])) {
    aturFlash("Produk tidak ditemukan.", "gagal");
    pindahKe("index.php");
}

switch ($aksi) {
    case "tambah":
        $_SESSION["keranjang"][$id] = ($_SESSION["keranjang"][$id] ?? 0) + 1;
        aturFlash($produk[$id]["nama"] . " ditambahkan ke keranjang.");
        // Kembali ke halaman asal (index atau keranjang)
        pindahKe(($_POST["kembali"] ?? "") === "keranjang" ? "keranjang.php" : "index.php");
        break;

    case "kurang":
        if (isset($_SESSION["keranjang"][$id])) {
            $_SESSION["keranjang"][$id]--;
            if ($_SESSION["keranjang"][$id] <= 0) {
                unset($_SESSION["keranjang"][$id]);
            }
        }
        break;

    case "hapus":
        unset($_SESSION["keranjang"][$id]);
        aturFlash($produk[$id]["nama"] . " dihapus dari keranjang.");
        break;

    case "kosongkan":
        unset($_SESSION["keranjang"]);
        aturFlash("Keranjang dikosongkan.");
        break;

    default:
        aturFlash("Aksi tidak dikenal.", "gagal");
}

pindahKe("keranjang.php");
