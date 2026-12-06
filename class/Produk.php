<?php
declare(strict_types=1);

final class Produk
{
    public function __construct(
        private string $kode,
        private string $nama,
        private float $harga,
        private int $stok
    ) {}

    public function ubahHarga(float $harga): void
    {
        if ($harga >= 0) {
            $this->harga = $harga;
        }
    }

    public function tambahStok(int $jumlah): void
    {
        $this->stok = max(0, $this->stok + $jumlah);
    }

    public function tampilkanInfo(): array
    {
        return ['kode' => $this->kode, 'nama' => $this->nama, 'harga' => $this->harga, 'stok' => $this->stok];
    }
}
