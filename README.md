# Langkah Praktikum 10 PHP OOP dan Framework Modular

**Nama:** Oan Najmi Zertho  
**NIM/Kelas:** 321510027 / I.25.3A  
**Prodi:** Teknik Informatika  
**Mata Kuliah:** Pemrograman Web  
**Dosen:** Agung Nugroho S.Kom, M.Kom

## Tujuan Praktikum

1. Menerapkan konsep class, object, property, method, constructor, dan visibility.
2. Membuat class Form untuk menghasilkan field HTML secara dinamis.
3. Mengelola data MySQL melalui class Database dan prepared statement.
4. Memisahkan module, template, konfigurasi, dan router.
5. Mengintegrasikan latihan OOP dan CRUD ke dalam aplikasi web modular.

## Struktur Project

    Lab10Web/
    |-- .htaccess
    |-- config.php
    |-- database.sql
    |-- index.php
    |-- functions.php
    |-- class/
    |   |-- Database.php
    |   |-- Form.php
    |   |-- Mahasiswa.php
    |   |-- Mobil.php
    |   |-- Produk.php
    |-- module/
    |   |-- oop/
    |   |-- form/
    |   |-- user/
    |   |-- barang/
    |   |-- artikel/
    |   |-- kategori/
    |-- template/
    |-- assets/
    |-- screenshots/

Class dan library disimpan dalam folder class. Setiap fitur memiliki folder module. Bagian tampilan yang digunakan bersama diletakkan pada folder template.

![Dashboard aplikasi Lab 10 setelah struktur modular disiapkan](screenshots/01-dashboard.png)

## Langkah Kerja

### 1. Membuat class dan object Mobil

Source code: class/Mobil.php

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
    }

Property dibuat private agar diakses melalui method class. Constructor memberi nilai awal pada object. Halaman module/oop/mobil.php membuat object dan menampilkan informasi mobil.

![Hasil latihan class Mobil](screenshots/02-class-mobil.png)

### 2. Mengerjakan latihan Mahasiswa dan Produk

Source code: class/Mahasiswa.php

    $mahasiswa = [
        new Mahasiswa('321510027', 'Oan Najmi Zertho', 'Teknik Informatika'),
        new Mahasiswa('321510028', 'Nadia Putri', 'Sistem Informasi'),
        new Mahasiswa('321510029', 'Raka Pratama', 'Manajemen Informatika'),
    ];
    $mahasiswa[0]->ubahProgramStudi('Teknik Informatika Terapan');

Halaman module/oop/mahasiswa.php membuat tiga object dengan identitas berbeda. Method ubahProgramStudi hanya mengubah object pertama. Class Produk pada module/oop/produk.php memakai method untuk mengubah harga dan menambah stok.

Source code: module/oop/produk.php

    $produk = new Produk('PRD-001', 'Keyboard Mekanis', 425000, 8);
    $produk->ubahHarga(399000);
    $produk->tambahStok(4);
    $data = $produk->tampilkanInfo();

![Tiga object Mahasiswa](screenshots/03-mahasiswa.png)

![Perubahan data object Produk](screenshots/04-produk.png)

### 3. Membuat class Form dinamis

Source code: pemakaian Form di module/form/demo.php

    $form = new Form(url('form/demo'), 'Tampilkan Data Form');
    $form->setValues($values);
    $form->addField('nama', 'Nama Lengkap', 'text', [], ['required' => true, 'maxlength' => 100]);
    $form->addField('tanggal_lahir', 'Tanggal Lahir', 'date', [], ['required' => true]);
    $form->addField('agama', 'Agama', 'select', ['' => 'Pilih agama', 'Islam' => 'Islam'], ['required' => true, 'default' => 'Islam']);
    $form->addField('hobi', 'Hobi', 'checkbox', ['Membaca' => 'Membaca', 'Coding' => 'Coding', 'Traveling' => 'Traveling']);
    $form->addField('alamat', 'Alamat Lengkap', 'textarea', [], ['required' => true, 'rows' => 4, 'default' => 'Alamat belum diisi']);
    $form->displayForm(csrf_token());

Method addField menyimpan definisi field, sedangkan displayForm menghasilkan elemen HTML. Class Form mendukung text, password, date, select, radio, checkbox, dan textarea. Data POST divalidasi sebelum ditampilkan kembali.

![Form dinamis dan hasil pengiriman](screenshots/05-form-dinamis.png)

### 4. Membuat class Database dan tabel users

Source code: class/Database.php

    $stmt = $this->conn->prepare(
        'INSERT INTO users (nama, email) VALUES (?, ?)'
    );
    $stmt->bind_param('ss', $nama, $email);
    return $stmt->execute();

File database.sql menyiapkan database latihan_oop dan tabel users. Halaman module/user/index.php menampilkan, menambah, dan menghapus data. Prepared statement memisahkan perintah SQL dari nilai masukan.

![Halaman pengelolaan data users](screenshots/06-database-users.png)

### 5. Menyusun aplikasi modular dan router

Source code: daftar route pada index.php

    $routes = [
        'home' => ['module/home.php', 'Dashboard', 'app'],
        'oop/mobil' => ['module/oop/mobil.php', 'Class Mobil', null],
        'form/demo' => ['module/form/demo.php', 'Form Dinamis', null],
        'database/users' => ['module/user/index.php', 'Pengelolaan User', 'users'],
        'barang/index' => ['module/barang/index.php', 'Data Barang', 'app'],
    ];

Router memilih file halaman hanya dari daftar route yang diizinkan. Header, navigasi, sidebar, dan footer dimuat bersama melalui folder template. Route yang tidak terdaftar menampilkan halaman 404.

![Dashboard dan navigasi template bersama](screenshots/07-dashboard-template.png)

### 6. Mengintegrasikan CRUD inventaris

Source code: operasi hapus pada class/Database.php

    $stmt = $this->conn->prepare(
        'DELETE FROM data_barang WHERE id_barang = ?'
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;

Module module/barang membaca data_barang dari database latihan1 Praktikum 8. Halaman daftar, tambah, ubah, dan hapus menggunakan class Database. Form tambah dan ubah dibuat memakai class Form. Penghapusan menggunakan POST dan token CSRF.

![Daftar barang dan aksi CRUD](screenshots/08-crud-barang.png)

### 7. Membuat module artikel dengan validasi

Source code: validasi pada module/artikel/form.php

    if ($values['judul'] === '' || strlen($values['judul']) > 150) {
        $errors[] = 'Judul wajib diisi dan maksimal 150 karakter.';
    }
    if ($values['isi'] === '') {
        $errors[] = 'Isi artikel wajib diisi.';
    }

Module artikel menyediakan daftar, tambah, ubah, dan hapus. Validasi dijalankan sebelum data disimpan. Jika input tidak valid, pesan kesalahan ditampilkan dan nilai yang sudah diketik tetap ada pada form.

![Daftar dan form artikel](screenshots/09-artikel.png)

### 8. Membuat module kategori dan memeriksa route 404

Source code: route kategori pada index.php

    'kategori/index' => ['module/kategori/index.php', 'Daftar Kategori', 'app'],
    'kategori/tambah' => ['module/kategori/form.php', 'Tambah Kategori', 'app'],
    'kategori/ubah' => ['module/kategori/form.php', 'Ubah Kategori', 'app'],
    'kategori/hapus' => ['module/kategori/hapus.php', 'Hapus Kategori', 'app'],

Kategori merupakan pengembangan CRUD mandiri. Proses tambah, baca, ubah, dan hapus menggunakan class Database. Route harus masuk whitelist; route yang tidak dikenal diarahkan ke halaman 404.

![Daftar kategori](screenshots/10-kategori.png)

![Route tidak dikenal menampilkan halaman 404](screenshots/11-router-404.png)

### 9. Menggunakan template dan URL rewrite

Source code: .htaccess

    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^ index.php [QSA,L]

File .htaccess meneruskan URL ringkas ke index.php. Template header dan footer digunakan pada setiap route. Nilai base_path pada config.php harus mengikuti nama folder project.

![Navigasi dan URL aplikasi](screenshots/12-template-url.png)

## Daftar Route

| URL | Fungsi |
| --- | --- |
| / | Dashboard |
| /oop/mobil | Contoh class Mobil |
| /oop/mahasiswa | Latihan class Mahasiswa |
| /oop/produk | Contoh class Produk |
| /form/demo | Form dinamis |
| /database/users | Pengelolaan data users |
| /barang/index | Daftar barang |
| /barang/tambah | Tambah barang |
| /barang/ubah?id=1 | Ubah barang |
| /artikel/index | Daftar artikel |
| /kategori/index | Daftar kategori |

## Kendala dan Solusi

| Kendala | Solusi |
| --- | --- |
| Koneksi database gagal | Periksa config.php dan pastikan MySQL aktif. |
| Tabel belum tersedia | Jalankan database.sql melalui phpMyAdmin. |
| Route menampilkan 404 | Periksa whitelist dan pengaturan URL rewrite Apache. |
| Field form tidak tampil | Periksa definisi addField dan atribut field. |

## Screenshot

Simpan bukti tampilan dengan nama file pada setiap langkah. Setiap gambar menunjukkan hasil halaman untuk langkah yang dijelaskan.
