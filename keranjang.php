<?php
require_once __DIR__ . '/awal.php';
wajibLogin();

$keranjang = $_SESSION["keranjang"] ?? [];
$total = 0;

$judulHalaman = "Keranjang";
require __DIR__ . '/header.php';
?>

<h2>Keranjang Belanja</h2>

<?php if (empty($keranjang)): ?>
    <p>Keranjang masih kosong. <a href="index.php">Belanja dulu</a>.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th>Aksi</th>
        </tr>
        <?php foreach ($keranjang as $id => $jumlah):
            if (!isset($produk[$id])) { continue; }
            $item = $produk[$id];
            $subtotal = $item["harga"] * $jumlah;
            $total += $subtotal;
        ?>
        <tr>
            <td><?= htmlspecialchars($item["nama"]) ?></td>
            <td><?= formatRupiah($item["harga"]) ?></td>
            <td><?= $jumlah ?></td>
            <td><?= formatRupiah($subtotal) ?></td>
            <td>
                <form method="post" action="keranjang-aksi.php" style="display:inline">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="hidden" name="kembali" value="keranjang">
                    <button name="aksi" value="tambah">+</button>
                    <button name="aksi" value="kurang">-</button>
                    <button name="aksi" value="hapus">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <th colspan="3">Total</th>
            <th colspan="2"><?= formatRupiah($total) ?></th>
        </tr>
    </table>

    <form method="post" action="keranjang-aksi.php" style="margin-top:12px">
        <button name="aksi" value="kosongkan">Kosongkan Keranjang</button>
    </form>
<?php endif; ?>

<?php require __DIR__ . '/footer.php'; ?>
