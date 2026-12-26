<?php
declare(strict_types=1);

final class Database
{
    private mysqli $conn;

    public function __construct(array $settings)
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(
                $settings['host'],
                $settings['username'],
                $settings['password'],
                $settings['db_name'],
                isset($settings['port']) ? (int) $settings['port'] : null
            );
            $this->conn->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $exception) {
            error_log('Database connection error: ' . $exception->getMessage());
            throw new RuntimeException('Koneksi database gagal. Periksa service MySQL dan konfigurasi database.');
        }
    }

    public function query(string $sql): mysqli_result|bool
    {
        return $this->conn->query($sql);
    }

    public function getAllUsers(): array
    {
        return $this->conn->query('SELECT id, nama, email, role FROM users ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser(string $nama, string $email): bool
    {
        $stmt = $this->conn->prepare('INSERT INTO users (nama, email) VALUES (?, ?)');
        $stmt->bind_param('ss', $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM users WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    public function findUserByEmail(string $email): ?array
    {
        $stmt = $this->conn->prepare(
            'SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function registerUser(string $nama, string $email, string $passwordHash): bool
    {
        $role = 'user';
        $stmt = $this->conn->prepare(
            'INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->bind_param('ssss', $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    public function getProducts(string $search = ''): array
    {
        $pattern = '%' . $search . '%';
        $stmt = $this->conn->prepare('SELECT id_barang, kategori, nama, gambar, harga_beli, harga_jual, stok FROM data_barang WHERE nama LIKE ? ORDER BY id_barang DESC');
        $stmt->bind_param('s', $pattern);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function findProduct(int $id): ?array
    {
        $stmt = $this->conn->prepare('SELECT id_barang, kategori, nama, gambar, harga_beli, harga_jual, stok FROM data_barang WHERE id_barang = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function saveProduct(array $data, ?int $id = null): bool
    {
        if ($id === null) {
            $stmt = $this->conn->prepare('INSERT INTO data_barang (kategori, nama, harga_beli, harga_jual, stok) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('ssddi', $data['kategori'], $data['nama'], $data['harga_beli'], $data['harga_jual'], $data['stok']);
        } else {
            $stmt = $this->conn->prepare('UPDATE data_barang SET kategori = ?, nama = ?, harga_beli = ?, harga_jual = ?, stok = ? WHERE id_barang = ?');
            $stmt->bind_param('ssddii', $data['kategori'], $data['nama'], $data['harga_beli'], $data['harga_jual'], $data['stok'], $id);
        }
        return $stmt->execute();
    }

    public function deleteProduct(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM data_barang WHERE id_barang = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    public function getArticles(): array
    {
        return $this->conn->query('SELECT id, judul, kategori, status, tag, isi, created_at FROM artikel ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
    }

    public function searchArticles(string $keyword, int $page, int $perPage): array
    {
        $pattern = '%' . $keyword . '%';
        $count = $this->conn->prepare(
            'SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ? OR isi LIKE ?'
        );
        $count->bind_param('ss', $pattern, $pattern);
        $count->execute();
        $total = (int) $count->get_result()->fetch_assoc()['total'];
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $totalPages);
        $offset = ($page - 1) * $perPage;

        $stmt = $this->conn->prepare(
            'SELECT id, judul, kategori, status, tag, isi, created_at
             FROM artikel
             WHERE judul LIKE ? OR isi LIKE ?
             ORDER BY id DESC
             LIMIT ? OFFSET ?'
        );
        $stmt->bind_param('ssii', $pattern, $pattern, $perPage, $offset);
        $stmt->execute();

        return [
            'data' => $stmt->get_result()->fetch_all(MYSQLI_ASSOC),
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => $totalPages,
            ],
        ];
    }

    public function findArticle(int $id): ?array
    {
        $stmt = $this->conn->prepare('SELECT id, judul, kategori, status, tag, isi FROM artikel WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function createArticle(array $data): int
    {
        $stmt = $this->conn->prepare('INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssss', $data['judul'], $data['kategori'], $data['status'], $data['tag'], $data['isi']);
        $stmt->execute();
        return (int) $stmt->insert_id;
    }

    public function saveArticle(array $data, ?int $id = null): bool
    {
        if ($id === null) {
            $stmt = $this->conn->prepare('INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('sssss', $data['judul'], $data['kategori'], $data['status'], $data['tag'], $data['isi']);
        } else {
            $stmt = $this->conn->prepare('UPDATE artikel SET judul = ?, kategori = ?, status = ?, tag = ?, isi = ? WHERE id = ?');
            $stmt->bind_param('sssssi', $data['judul'], $data['kategori'], $data['status'], $data['tag'], $data['isi'], $id);
        }
        return $stmt->execute();
    }

    public function deleteArticle(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM artikel WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    public function getCategories(): array
    {
        return $this->conn->query('SELECT id, nama FROM kategori_artikel ORDER BY nama')->fetch_all(MYSQLI_ASSOC);
    }

    public function findCategory(int $id): ?array
    {
        $stmt = $this->conn->prepare('SELECT id, nama FROM kategori_artikel WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function saveCategory(string $nama, ?int $id = null): bool
    {
        if ($id === null) {
            $stmt = $this->conn->prepare('INSERT INTO kategori_artikel (nama) VALUES (?)');
            $stmt->bind_param('s', $nama);
        } else {
            $stmt = $this->conn->prepare('UPDATE kategori_artikel SET nama = ? WHERE id = ?');
            $stmt->bind_param('si', $nama, $id);
        }
        return $stmt->execute();
    }

    public function deleteCategory(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM kategori_artikel WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    public function close(): void
    {
        $this->conn->close();
    }
}
