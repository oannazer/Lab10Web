<?php
declare(strict_types=1);

final class Mahasiswa
{
    public function __construct(
        private string $nim,
        private string $nama,
        private string $programStudi
    ) {}

    public function ubahProgramStudi(string $programStudi): void
    {
        $this->programStudi = $programStudi;
    }

    public function tampilkanData(): array
    {
        return ['nim' => $this->nim, 'nama' => $this->nama, 'program_studi' => $this->programStudi];
    }
}
