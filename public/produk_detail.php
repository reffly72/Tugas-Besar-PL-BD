<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../src/ProdukRepository.php';

$idProduk = (int) ($_GET['id'] ?? 0);
if ($idProduk <= 0) {
    header('Location: produk.php');
    exit;
}

$produk = null;
$daftarVarian = [];
$pesanError = '';

$database = new Database();

try {
    $conn = $database->getConnection();
    $repo = new ProdukRepository($conn, false);

    $produk = $repo->cariBerdasarkanId($idProduk);
    if ($produk !== null) {
        $daftarVarian = $repo->varianBerdasarkanProduk($idProduk);
    }
} catch (Throwable $e) {
    error_log('Produk Detail Error: ' . $e->getMessage());
    $pesanError = 'Detail varian produk belum bisa dimuat. Silakan coba lagi.';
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
    <title>Detail Varian Produk</title>
</head>
<body>
    <p><a href="produk.php">&larr; Kembali ke Katalog Produk</a></p>

    <?php if ($pesanError !== ''): ?>
        <p><?= e($pesanError) ?></p>
    <?php elseif ($produk === null): ?>
        <p>Data produk tidak ditemukan.</p>
    <?php else: ?>
        <h1><?= e($produk['nama_produk']) ?></h1>
        <p><strong>Kategori:</strong> <?= e($produk['nama_kategori']) ?></p>
        <p><strong>Deskripsi:</strong> <?= e($produk['deskripsi'] ?? '-') ?></p>
        <p>
            <strong>Spesifikasi:</strong> <?= e($produk['bahan']) ?>,
            Lebar <?= e($produk['lebar_cm']) ?> cm,
            Gramasi <?= e($produk['gramasi']) ?> gsm
        </p>
        <p>
            <strong>Harga:</strong>
            Rp <?= e(number_format((float) $produk['harga_per_satuan'], 0, ',', '.')) ?> / <?= e($produk['satuan']) ?>
            (Min. Order: <?= e(number_format((float) $produk['min_order'], 2, ',', '.')) ?> <?= e($produk['satuan']) ?>)
        </p>

        <h2>Daftar Varian Warna &amp; Motif</h2>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Warna</th>
                    <th>Motif</th>
                    <th>Stok Tersedia</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($daftarVarian === []): ?>
                    <tr>
                        <td colspan="4">Belum ada data varian untuk produk ini.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarVarian as $varian): ?>
                        <tr>
                            <td><?= e($varian['sku']) ?></td>
                            <td><?= e($varian['warna']) ?></td>
                            <td><?= e($varian['motif']) ?></td>
                            <td><?= e(number_format((float) $varian['stok'], 2, ',', '.')) ?> <?= e($produk['satuan']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>