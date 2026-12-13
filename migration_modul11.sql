USE latihan_oop;

-- Jalankan satu kali untuk tabel users yang dibuat pada Praktikum 10.
-- Akun lama tidak bisa login sebelum kata sandinya diatur ulang dan di-hash.
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Setelah akun lama diberi password baru melalui proses aman, ubah kolom ini:
-- ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;
