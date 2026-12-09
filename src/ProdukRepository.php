<?php
declare(strict_types=1);

class ProdukRepository
{
    public function __construct(
        private ?mysqli $db = null,
        private bool $pakaiDataPalsu = false
    ) {}

    public function semua(string $keyword = ''): array
    {
        if ($this->pakaiDataPalsu || $this->db === null) {
            $dummy = [
                [
                    'id_produk' => 1,
                    'nama_kategori' => 'Kain Katun',
                    'nama_produk' => 'Katun Jepang Tokai Senko',
                    'bahan' => '100% Katun',
                    'lebar_cm' => 150,
                    'gramasi' => 135,
                    'satuan' => 'Meter',
                    'harga_per_satuan' => 38000.00,
                    'min_order' => 1.00,
                    'jumlah_varian' => 2,
                    'total_stok' => 77.50,
                ],
                [
                    'id_produk' => 2,
                    'nama_kategori' => 'Kain Linen & Rayon',
                    'nama_produk' => 'Linen Rami Premium',
                    'bahan' => 'Linen Rami',
                    'lebar_cm' => 150,
                    'gramasi' => 180,
                    'satuan' => 'Meter',
                    'harga_per_satuan' => 42000.00,
                    'min_order' => 0.50,
                    'jumlah_varian' => 1,
                    'total_stok' => 19.50,
                ],
            ];

            $keyword = trim($keyword);
            if ($keyword === '') {
                return $dummy;
            }

            return array_values(array_filter(
                $dummy,
                static fn(array $row): bool =>
                    stripos($row['nama_produk'], $keyword) !== false ||
                    stripos($row['bahan'], $keyword) !== false ||
                    stripos($row['nama_kategori'], $keyword) !== false
            ));
        }

        $keyword = trim($keyword);
        $sqlBase = 'SELECT
                        p.id_produk,
                        k.nama_kategori,
                        p.nama_produk,
                        p.bahan,
                        p.lebar_cm,
                        p.gramasi,
                        p.satuan,
                        p.harga_per_satuan,
                        p.min_order,
                        COUNT(v.id_varian) AS jumlah_varian,
                        COALESCE(SUM(v.stok), 0) AS total_stok
                    FROM produk p
                    INNER JOIN kategori k ON p.id_kategori = k.id_kategori
                    LEFT JOIN varian_produk v ON p.id_produk = v.id_produk';

        if ($keyword !== '') {
            $stmt = $this->db->prepare(
                $sqlBase . ' WHERE p.nama_produk LIKE ? OR p.bahan LIKE ? OR k.nama_kategori LIKE ? OR v.sku LIKE ?
                             GROUP BY p.id_produk
                             ORDER BY p.id_produk DESC'
            );
            $param = "%{$keyword}%";
            $stmt->bind_param('ssss', $param, $param, $param, $param);
        } else {
            $stmt = $this->db->prepare(
                $sqlBase . ' GROUP BY p.id_produk
                             ORDER BY p.id_produk DESC'
            );
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
        $stmt->close();

        return $rows;
    }

    public function varianBerdasarkanProduk(int $idProduk): array
    {
        if ($this->pakaiDataPalsu || $this->db === null) {
            return [];
        }

        $stmt = $this->db->prepare(
            'SELECT id_varian, id_produk, warna, motif, stok, sku
             FROM varian_produk
             WHERE id_produk = ?
             ORDER BY id_varian ASC'
        );
        $stmt->bind_param('i', $idProduk);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
        $stmt->close();

        return $rows;
    }


    public function cariBerdasarkanId(int $idProduk): ?array
    {
        if ($this->pakaiDataPalsu || $this->db === null) {
            return null;
        }

        $stmt = $this->db->prepare(
            'SELECT p.id_produk, k.nama_kategori, p.nama_produk, p.deskripsi,
                    p.bahan, p.lebar_cm, p.gramasi, p.satuan, p.harga_per_satuan, p.min_order
             FROM produk p
             INNER JOIN kategori k ON p.id_kategori = k.id_kategori
             WHERE p.id_produk = ?'
        );
        $stmt->bind_param('i', $idProduk);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $result->free();
        $stmt->close();

        return $row ?: null;
    }
}