<?php
require_once __DIR__ . '/awal.php';
wajibLogin();

$judulHalaman = "Daftar Produk";
require __DIR__ . '/header.php';
?>

<h2>Daftar Produk</h2>

<?php foreach ($produk as $id => $item): ?>
    <div class="kartu">
        <strong><?= htmlspecialchars($item["nama"]) ?></strong><br>
        <?= formatRupiah($item["harga"]) ?>
        <form method="post" action="keranjang-aksi.php" style="display:inline; float:right;">
            <input type="hidden" name="aksi" value="tambah">
            <input type="hidden" name="id" value="<?= $id ?>">
            <button type="submit">+ Keranjang</button>
        </form>
        <div style="clear:both"></div>
    </div>
<?php endforeach; ?>

<?php require __DIR__ . '/footer.php'; ?>
