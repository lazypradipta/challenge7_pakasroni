<?php
// Header bersama. Variabel $judulHalaman diisi dari halaman yang memanggil.
// Pastikan awal.php sudah di-require SEBELUM file ini.

function formatRupiah(int $angka): string
{
    return "Rp " . number_format($angka, 0, ",", ".");
}

$judulHalaman = $judulHalaman ?? "Toko Online";
$flash = ambilFlash(); // pesan sekali tampil, otomatis terhapus
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($judulHalaman) ?> - Toko Online</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 16px; }
        nav { display: flex; gap: 16px; align-items: center; padding-bottom: 12px; border-bottom: 1px solid #ccc; }
        nav .kanan { margin-left: auto; }
        .flash { padding: 10px; margin: 12px 0; border-radius: 4px; }
        .sukses { background: #d4edda; color: #155724; }
        .gagal  { background: #f8d7da; color: #721c24; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .kartu { border: 1px solid #ccc; padding: 12px; margin: 8px 0; border-radius: 4px; }
        input[type=text], input[type=password] { padding: 6px; width: 100%; box-sizing: border-box; }
        button { padding: 6px 12px; cursor: pointer; }
    </style>
</head>
<body>
<nav>
    <strong>Toko Online</strong>
    <a href="index.php">Produk</a>
    <a href="keranjang.php">Keranjang (<?= jumlahDiKeranjang() ?>)</a>
    <span class="kanan">
        <?php if (isset($_SESSION["pengguna"])): ?>
            Halo, <?= htmlspecialchars($pengguna[$_SESSION["pengguna"]]["nama"]) ?>
            | <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </span>
</nav>

<?php if ($flash): ?>
    <div class="flash <?= htmlspecialchars(strtolower($flash["jenis"])) ?>">
        <?= htmlspecialchars($flash["pesan"]) ?>
    </div>
<?php endif; ?>
