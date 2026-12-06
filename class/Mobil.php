<?php
declare(strict_types=1);

final class Mobil
{
    public function __construct(
        private string $warna = 'Biru',
        private string $merk = 'BMW',
        private int $harga = 10000000
    ) {}

    public function gantiWarna(string $warnaBaru): void
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo(): array
    {
        return ['merk' => $this->merk, 'warna' => $this->warna, 'harga' => $this->harga];
    }
}
