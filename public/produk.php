<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../src/ProdukRepository.php';

$pakaiDataPalsu = false;
$keyword = trim((string) ($_GET['q'] ?? ''));
$daftarProduk = [];
$pesanError = '';

$database = new Database();

try {
    if ($pakaiDataPalsu) {
        $repo = new ProdukRepository(null, true);
    } else {
        $conn = $database->getConnection();
        $repo = new ProdukRepository($conn, false);
    }

    $daftarProduk = $repo->semua($keyword);
} catch (Throwable $e) {
    error_log('Produk List Error: ' . $e->getMessage());
    $pesanError = 'Data produk belum bisa dimuat. Silakan coba lagi.';
} finally {
    $database->closeConnection();
}

function e(string|int|float $nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Produk Kain</title>
</head>
<body>
    <h1>Katalog Produk Kain</h1>

    <form method="get" action="">
        <input type="text" name="q" value="<?= e($keyword) ?>" placeholder="Cari nama kain, bahan, kategori, atau SKU">
        <button type="submit">Cari</button>
        <?php if ($keyword !== ''): ?>
            <a href="produk.php">Reset</a>
        <?php endif; ?>
    </form>

    <?php if ($pesanError !== ''): ?>
        <p><?= e($pesanError) ?></p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Nama Produk</th>
                    <th>Spesifikasi Kain</th>
                    <th>Harga / Satuan</th>
                    <th>Min. Order</th>
                    <th>Varian &amp; Total Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($daftarProduk === []): ?>
                    <tr>
                        <td colspan="7">Belum ada data produk.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarProduk as $item): ?>
                        <tr>
                            <td><?= e($item['nama_kategori']) ?></td>
                            <td><?= e($item['nama_produk']) ?></td>
                            <td>
                                <?= e($item['bahan']) ?>
                                (Lebar <?= e($item['lebar_cm']) ?> cm, <?= e($item['gramasi']) ?> gsm)
                            </td>
                            <td>
                                Rp <?= e(number_format((float) $item['harga_per_satuan'], 0, ',', '.')) ?>
                                / <?= e($item['satuan']) ?>
                            </td>
                            <td><?= e(number_format((float) $item['min_order'], 2, ',', '.')) ?> <?= e($item['satuan']) ?></td>
                            <td>
                                <?= e($item['jumlah_varian']) ?> varian
                                (<?= e(number_format((float) $item['total_stok'], 2, ',', '.')) ?> <?= e($item['satuan']) ?>)
                            </td>
                            <td>
                                <a href="produk_detail.php?id=<?= e($item['id_produk']) ?>">Lihat Varian</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>