# Langkah Praktikum 10, 11 dan 12 Pemrograman Web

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

Screenshot Praktikum 10 yang sudah ada tetap disimpan di folder screenshots. Bagian berikut mencatat pengembangan Praktikum 11 pada base project yang sama.

## Praktikum 11 - Autentikasi dan Manajemen Sesi

Praktikum 11 melanjutkan struktur Lab10Web. Class, halaman OOP, inventaris, artikel, kategori, router, dan template Praktikum 10 tetap digunakan. Fitur tambahan mencakup registrasi, login, logout, session, profil, pembatasan route, dan role admin.

### Perubahan struktur

    class/
    |-- Auth.php
    |-- Database.php
    module/
    |-- auth/
    |   |-- register.php
    |   |-- login.php
    |   |-- logout.php
    |-- dashboard/index.php
    |-- profile/index.php
    |-- admin/index.php
    template/403.php
    migration_modul11.sql
    assets/auth.css

### 1. Menyiapkan skema akun

Tabel users pada database latihan_oop memerlukan password_hash dan role. Untuk instalasi baru, database.sql sudah membuat kedua kolom tersebut. Untuk database Praktikum 10 yang sudah ada, jalankan migration_modul11.sql satu kali melalui phpMyAdmin. Skrip menambahkan hash sementara sebagai nullable agar akun lama tidak diberi password palsu. Akun lama perlu diberi password baru melalui proses reset yang aman sebelum kolom tersebut diubah menjadi NOT NULL.

    ALTER TABLE users
        ADD COLUMN password_hash VARCHAR(255) NULL,
        ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

Email tetap unik. Password tidak disimpan sebagai teks biasa. Registrasi publik selalu menetapkan role user dari server.

### 2. Memperluas class Database

Class Database menambahkan findUserByEmail untuk membaca akun dengan prepared statement, serta registerUser untuk menyimpan nama, email, hash, dan role user. Query tidak menerima role dari form publik.

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $db->registerUser($nama, $email, $hash);

Prepared statement mengikat nilai input sebagai parameter. Duplikasi email ditangani dengan pemeriksaan akun dan constraint unik pada database.

### 3. Membuat class Auth dan memulai session

class/Auth.php menyediakan check, user, hasRole, requireLogin, dan logout. Front controller memulai session sebelum membuat output. Cookie session menggunakan HttpOnly dan SameSite Lax, lalu ID session diperbarui setelah login berhasil.

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'nama' => (string) $user['nama'],
        'email' => (string) $user['email'],
        'role' => (string) $user['role'],
    ];

Password dan hash tidak dimasukkan ke dalam session. Token CSRF digunakan pada form autentikasi dan permintaan logout.

### 4. Menambahkan registrasi dengan validasi

Form registrasi memeriksa nama, format email, panjang password minimal delapan karakter, dan kesesuaian konfirmasi. Server melakukan validasi meskipun browser juga memiliki atribut required dan minlength.

![Form registrasi Praktikum 11](screenshots/13-auth-register.png)

Setelah formulir berhasil dikirim, akun disimpan dengan role user. Kolom password_hash berisi hasil password_hash, bukan password yang diketik.

![Password tersimpan sebagai hash](screenshots/22-auth-password-hash.png)

### 5. Menambahkan login dan verifikasi password

Login mencari akun berdasarkan email lalu memeriksa password dengan password_verify. Pesan gagal bersifat umum agar sistem tidak mengungkap apakah email tertentu sudah terdaftar.

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $sessionUser;
    }

![Halaman login](screenshots/14-auth-login.png)

![Pesan umum untuk login yang gagal](screenshots/15-auth-login-gagal.png)

### 6. Membatasi dashboard dan menampilkan profil

Route dashboard dan profil memerlukan session login. Informasi nama, email, dan role ditampilkan dengan escaping HTML. Refresh halaman tetap mempertahankan status login karena session disimpan oleh server.

![Dashboard akun setelah login](screenshots/16-auth-dashboard.png)

![Profil pengguna dari data session](screenshots/17-auth-profile.png)

### 7. Melindungi route CRUD lama

Router memeriksa session sebelum menjalankan route perubahan data barang, artikel, dan kategori. Halaman daftar yang bersifat baca tetap dapat diakses. Pemeriksaan ada di sisi server sehingga mengetik URL langsung tidak melewati aturan akses.

| Jenis route | Akses |
| --- | --- |
| Daftar barang, artikel, kategori | Publik |
| Tambah, ubah, hapus barang | Login |
| Tambah, ubah, hapus artikel | Login |
| Tambah, ubah, hapus kategori | Login |
| Dashboard dan profil | Login |
| Kelola pengguna dan panel admin | Role admin |

### 8. Menguji role admin

Tidak ada pilihan role pada form registrasi. Untuk pengujian lokal, setelah satu akun dibuat, ubah role akun tersebut melalui phpMyAdmin:

    UPDATE users SET role = 'admin' WHERE email = 'alamat-akun-uji@example.com';

Akun role user yang mencoba membuka route admin menerima respons 403 dari server. Route kelola pengguna juga memerlukan role admin. Menyembunyikan menu hanya mengatur tampilan dan tidak menggantikan pemeriksaan route.

![Route admin menolak akun dengan role user](screenshots/18-auth-role-user-403.png)

![Panel admin setelah akun uji memiliki role admin](screenshots/19-auth-role-admin.png)

Route kelola pengguna hanya tampil dan dapat dibuka oleh akun admin.

![Daftar akun untuk admin](screenshots/23-auth-manage-users.png)

### 9. Logout dan pengujian session

Logout hanya menerima metode POST dan memeriksa token CSRF. Data session dihapus, cookie session kedaluwarsa, lalu browser diarahkan ke halaman login. Akses dashboard setelah logout kembali meminta login.

![Halaman login setelah logout](screenshots/20-auth-logout.png)

![Route dashboard meminta login setelah session berakhir](screenshots/21-auth-session-ended.png)

Session tetap aktif saat halaman dimuat ulang selama pengguna belum logout.

![Session masih aktif setelah refresh](screenshots/24-auth-session-refresh.png)

### Daftar route Praktikum 11

| URL | Fungsi | Akses |
| --- | --- | --- |
| /auth/register | Membuat akun role user | Publik |
| /auth/login | Memverifikasi kredensial dan membuat session | Publik |
| /auth/logout | Menghapus session melalui POST | Login |
| /dashboard/index | Dashboard akun | Login |
| /profile/index | Profil dari session | Login |
| /admin/index | Contoh area khusus admin | Admin |
| /database/users | Daftar akun dan tautan pendaftaran | Admin |

Route CRUD sebelumnya tetap tercantum pada index.php. Semua route mengarah ke file melalui whitelist.

### Skenario pengujian

| Skenario | Hasil yang diharapkan |
| --- | --- |
| Daftar dengan email tidak valid | Registrasi ditolak |
| Password kurang dari delapan karakter | Registrasi ditolak oleh server |
| Konfirmasi password berbeda | Registrasi ditolak |
| Daftar dengan email yang sudah dipakai | Pesan email sudah terdaftar |
| Registrasi berhasil | Kolom password_hash berisi hash dan role bernilai user |
| Login dengan password salah | Pesan gagal umum ditampilkan |
| Login berhasil | ID session diperbarui dan dashboard dapat dibuka |
| Buka dashboard tanpa login | Browser diarahkan ke halaman login |
| User membuka route admin | Server mengembalikan 403 |
| Logout lalu membuka dashboard | Session telah berakhir dan login diminta kembali |

### Kendala dan solusi

| Kendala | Solusi |
| --- | --- |
| Kolom password_hash belum ada | Jalankan migration_modul11.sql satu kali pada database Praktikum 10 |
| Login selalu gagal pada akun lama | Akun lama belum memiliki hash; lakukan reset password, jangan mengisi password teks biasa |
| Session tidak bertahan | Pastikan session_start dipanggil oleh front controller sebelum output |
| Terjadi 403 pada route admin | Pastikan akun uji memiliki role admin pada database |
| Route autentikasi tidak ditemukan | Periksa whitelist router, RewriteBase, dan mod_rewrite Apache |

### Sumber kode utama Praktikum 11

| File | Fungsi |
| --- | --- |
| class/Auth.php | Status login, data session, role, dan logout |
| class/Database.php | Lookup akun dan registrasi dengan prepared statement |
| index.php | Session, whitelist route, dan proteksi server-side |
| module/auth/register.php | Validasi dan registrasi password hash |
| module/auth/login.php | Verifikasi password dan regenerasi session ID |
| module/auth/logout.php | Logout POST dengan token CSRF |
| module/dashboard/index.php | Dashboard setelah login |
| module/profile/index.php | Tampilan profil dari session |
| module/admin/index.php | Contoh route khusus admin |
| template/header.php dan template/sidebar.php | Navigasi sesuai status login dan role |

## Praktikum 12 Integrasi API REST, JSON, Fetch dan AJAX

Praktikum ini melanjutkan Lab10Web yang sudah memiliki router, CRUD artikel, login, dan session. Halaman Artikel API mengambil serta mengubah data artikel melalui Fetch tanpa memuat ulang halaman. Database dan tabel dari praktikum sebelumnya tetap digunakan.

### Tujuan

1. Membuat endpoint PHP yang mengirim JSON dan status HTTP.
2. Mengambil daftar artikel dan menampilkan kondisi loading, kosong, dan gagal.
3. Mengirim artikel dengan POST setelah login serta memvalidasi data di server.
4. Menguji perubahan dan penghapusan artikel dengan PATCH dan DELETE. Endpoint juga mendukung PUT.
5. Memeriksa request, response, autentikasi, dan perlindungan CSRF.

### Perubahan struktur dan sumber kode

| File | Fungsi |
| --- | --- |
| api/artikel.php | Endpoint JSON untuk membaca dan mengubah artikel |
| class/Database.php | Menyediakan method artikel dengan prepared statement |
| module/artikel/api-demo.php | Form, daftar artikel, dan riwayat request |
| assets/js/artikel-api.js | Fetch, pengiriman form, dan pembaruan DOM |
| assets/api.css | Tampilan halaman API |
| index.php | Mendaftarkan route artikel/api-demo |
| template/header.php dan template/sidebar.php | Menyediakan menu API Artikel |

### Menjalankan halaman

Gunakan Apache, MySQL, database, dan akun login dari Praktikum 10 dan 11 yang sudah berjalan. Buka http://localhost/lab10_php_oop/artikel/api-demo untuk halaman demo. Endpoint langsung tersedia di http://localhost/lab10_php_oop/api/artikel.php. Login melalui menu Login sebelum melakukan perubahan data. Tidak diperlukan pembuatan database baru untuk langkah ini.

### 1. Membuat endpoint GET

Source code: api/artikel.php dan class/Database.php

Endpoint PHP berdiri sendiri sehingga respons tidak tercampur template HTML. GET tanpa ID mengirim daftar artikel dan kategori. Parameter id digunakan untuk membaca satu artikel. Ketika tabel kosong, data berupa array kosong.

    if ($method === 'GET') {
        if ($id === null) {
            respond(200, ['success' => true, 'data' => $db->getArticles(), 'categories' => array_column($db->getCategories(), 'nama')]);
        }
        $article = $db->findArticle($id);
        if (!$article) apiError(404, 'Artikel tidak ditemukan.');
        respond(200, ['success' => true, 'data' => $article]);
    }

![Respons JSON endpoint](screenshots/33-api-json.png)

### 2. Menampilkan data dengan Fetch

Source code: module/artikel/api-demo.php dan assets/js/artikel-api.js

Route artikel/api-demo membuka halaman demo. JavaScript membaca alamat endpoint dari atribut data pada halaman. Saat halaman dibuka atau tombol Muat ulang data ditekan, fungsi loadArticles menampilkan pesan memuat data dan meminta daftar melalui GET. Hasil kosong menampilkan pesan belum ada artikel. Jika request gagal, pesan kesalahan ditampilkan pada halaman.

    async function request(method = 'GET', id = null, payload = null) {
        const url = endpoint + (id === null ? '' : `?id=${encodeURIComponent(id)}`);
        const options = { method, credentials: 'same-origin', headers: { Accept: 'application/json' } };
        if (method !== 'GET') options.headers['X-CSRF-Token'] = csrf || '';
        if (payload !== null) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(payload);
        }
        const response = await fetch(url, options);
        const result = await response.json();
        if (!response.ok || !result.success) throw new Error(result.message || `HTTP ${response.status}`);
        return result;
    }

Potongan di atas memperlihatkan alur utama. Source lengkap juga mencatat respons dan menangani kegagalan jaringan serta respons yang bukan JSON. Judul dan isi dipasang memakai textContent agar karakter HTML ditampilkan sebagai teks.

![GET dan kondisi daftar kosong](screenshots/25-api-get.png)

### 3. Memeriksa Network

Buka DevTools dengan F12, pilih Network dan filter Fetch/XHR, lalu muat ulang halaman. Pilih artikel.php untuk melihat Headers, status, dan Response. Pada POST, bagian Payload memperlihatkan JSON yang dikirim. Hindari membagikan cookie dan token dari header.

![Network memperlihatkan GET dan status 200](screenshots/35-api-network.jpg)

![Network memperlihatkan POST dan status 401](screenshots/36-api-network-post-headers.png)

![Respons JSON penolakan pada Network](screenshots/37-api-network-post-response.png)

### 4. Melindungi operasi tulis

Source code: api/artikel.php dan class/Auth.php

POST, PUT, PATCH, dan DELETE memerlukan session login. Endpoint memeriksa token CSRF pada header X-CSRF-Token. Jika belum login, endpoint mengembalikan 401 dalam bentuk JSON. Jika token tidak valid, respons menggunakan 403. Hak tulis mengikuti CRUD artikel yang sudah tersedia untuk pengguna login.

    session_start();
    if (!Auth::check()) {
        apiError(401, 'Silakan login terlebih dahulu.');
    }
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || !isset($_SESSION['_csrf']) || !hash_equals((string) $_SESSION['_csrf'], $token)) {
        apiError(403, 'Token keamanan tidak valid. Muat ulang halaman.');
    }

![POST tanpa login ditolak dengan status 401](screenshots/26-api-unauthorized.png)

### 5. Mengirim form dengan POST

Source code: module/artikel/api-demo.php, assets/js/artikel-api.js, dan class/Database.php

Setelah login, form menampilkan judul, kategori, status, tag, dan isi. Event submit membatalkan pengiriman form biasa lalu mengirim payload JSON. Server memeriksa tipe data, judul, isi, kategori, status, dan panjang tag sebelum menyimpan artikel. POST berhasil mengembalikan 201 dan ID artikel. Daftar dimuat ulang melalui GET.

    form.addEventListener('submit', async event => {
        event.preventDefault();
        const payload = Object.fromEntries(new FormData(form).entries());
        const result = await request(editingId === null ? 'POST' : 'PATCH', editingId, payload);
    });

Potongan memperlihatkan inti pengiriman. Implementasi lengkap menangani pesan, status tombol, reset form, dan pemuatan ulang daftar.

![Form artikel setelah login](screenshots/27-api-form.png)

![Validasi POST mengembalikan 400](screenshots/28-api-validasi.png)

![POST berhasil dengan respons 201](screenshots/29-api-post.png)

### 6. Mengubah dan menghapus artikel

Tombol Ubah mengisi form dari data artikel. Saat perubahan disimpan, PATCH mengirim data beserta ID pada query string. Tombol Hapus meminta konfirmasi lalu mengirim DELETE. Query perubahan dan penghapusan menggunakan prepared statement di class Database.

    $stmt = $this->conn->prepare('DELETE FROM artikel WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;

![PATCH berhasil](screenshots/30-api-patch.png)

![DELETE berhasil dan daftar kembali kosong](screenshots/31-api-delete.png)

### 7. Memeriksa data tersimpan

Daftar Fetch menampilkan artikel contoh yang tersimpan. Buka tabel artikel pada database latihan1 di phpMyAdmin untuk memeriksa ID, judul, kategori, status, tag, dan isi.

![Daftar artikel setelah penyimpanan](screenshots/32-api-daftar.png)

![Data artikel di phpMyAdmin](screenshots/34-api-database.png)

### URL dan metode

| Method | URL relatif | Akses | Hasil |
| --- | --- | --- | --- |
| GET | api/artikel.php | Publik | 200 daftar artikel dan kategori |
| GET | api/artikel.php?id=2 | Publik | 200 satu artikel atau 404 |
| POST | api/artikel.php | Login dan CSRF | 201 artikel baru |
| PUT | api/artikel.php?id=2 | Login dan CSRF | 200 penggantian data |
| PATCH | api/artikel.php?id=2 | Login dan CSRF | 200 perubahan data |
| DELETE | api/artikel.php?id=2 | Login dan CSRF | 200 penghapusan |

ID pada contoh mengikuti data yang tersedia. Untuk POST, PUT, dan PATCH gunakan Content-Type application/json. PUT menerima data artikel lengkap. PATCH mempertahankan field yang tidak dikirim.

Contoh body POST

    {
      "judul": "Belajar REST API",
      "kategori": "PHP",
      "status": "terbit",
      "tag": "REST, JSON",
      "isi": "Contoh artikel melalui Fetch."
    }

Contoh respons berhasil

    {"success":true,"message":"Artikel berhasil ditambahkan.","id":2}

Contoh respons validasi

    {"success":false,"message":"Judul dan isi wajib diisi. Judul maksimal 150 karakter."}

### Status dan debugging

| Status atau kendala | Pemeriksaan |
| --- | --- |
| 200 dan 201 | Periksa data atau ID pada respons JSON |
| 400 | Periksa ID, field wajib, kategori, status, dan bentuk JSON |
| 401 | Login kembali sebelum mengirim perubahan |
| 403 | Muat ulang halaman untuk mendapatkan token CSRF yang sesuai session |
| 404 | Periksa ID artikel dan alamat endpoint |
| 405 | Gunakan method yang didukung endpoint |
| 415 | Periksa Content-Type application/json |
| 500 | Periksa log PHP dan koneksi database di server |
| Respons bukan JSON | Buka Network dan periksa apakah respons berisi pesan PHP atau HTML |
| Fetch gagal jaringan | Periksa Apache dan alamat endpoint melalui Network serta Console |

Pengujian melalui halaman demo mencakup GET kosong dan berisi data, POST tanpa login, validasi kosong, POST berhasil, PATCH, dan DELETE. Bukti Network menunjukkan GET dan POST tanpa login. Status lain pada tabel merupakan panduan penanganan dan dapat diuji sesuai kondisi.

### Jawaban pertanyaan pemahaman

1. API adalah antarmuka komunikasi perangkat lunak. REST API mengikuti gaya arsitektur REST dengan resource dan semantik HTTP.
2. Endpoint adalah alamat yang menerima request untuk suatu resource atau operasi.
3. GET membaca, POST membuat, PUT mengganti representasi resource, PATCH mengubah sebagian, dan DELETE menghapus.
4. JSON mudah dibaca dan didukung banyak bahasa pemrograman.
5. JSON memakai struktur objek atau array dalam teks JSON. Form-urlencoded mengirim pasangan nama dan nilai dengan pengodean URL.
6. Fetch tidak otomatis gagal untuk status HTTP 400 atau 500. response.ok membantu memeriksa keberhasilan status.
7. JSON.stringify mengubah objek JavaScript menjadi teks JSON. response.json membaca body respons menjadi nilai JavaScript.
8. Server harus memvalidasi karena request dapat dikirim langsung tanpa melalui form browser.
9. Browser dapat mengirim cookie session dalam request yang dipicu situs lain. Token CSRF membantu memastikan request perubahan berasal dari halaman yang sah.
10. 401 berarti autentikasi diperlukan, 403 berarti akses ditolak, 404 berarti resource tidak ditemukan, dan 500 berarti terjadi kesalahan server.

## Modul 13: Pengujian, debugging, performa, usability, dan pagination AJAX

Bagian ini melanjutkan aplikasi Lab10Web. Modul meminta pengujian fungsional, pemeriksaan kesalahan, audit performa pada dua halaman, evaluasi usability dengan sedikitnya tiga responden, serta pagination dan pencarian artikel tanpa memuat ulang halaman.

### Latihan pagination dan pencarian AJAX

#### Langkah 1: Menyiapkan endpoint daftar artikel

File `api/artikel-list.php` menerima request GET dengan parameter `q`, `page`, dan `per_page`. Endpoint memeriksa panjang kata kunci, nomor halaman positif, ukuran halaman 5, 10, atau 20, serta method request. Hasil dan metadata pagination dikirim sebagai JSON. Kesalahan server dicatat pada log dan detail teknis tidak dikirim kepada browser.

```php
$rawKeyword = $_GET['q'] ?? '';
$rawPage = $_GET['page'] ?? '1';
$rawPerPage = $_GET['per_page'] ?? '10';

if (!is_string($rawKeyword) || mb_strlen(trim($rawKeyword)) > 100) {
    listResponse(400, ['success' => false, 'message' => 'Kata kunci tidak valid.']);
}
if (!is_string($rawPage) || filter_var($rawPage, FILTER_VALIDATE_INT) === false || (int) $rawPage < 1) {
    listResponse(400, ['success' => false, 'message' => 'Nomor halaman harus positif.']);
}
```

Validasi menjaga bentuk parameter tetap sesuai sebelum dipakai untuk query. Nilai pencarian tetap diproses sebagai parameter prepared statement.

#### Langkah 2: Menghitung data dan mengambil satu halaman

Method `searchArticles` di `class/Database.php` menghitung seluruh hasil yang cocok, lalu meminta hanya baris untuk halaman yang diminta menggunakan `LIMIT` dan `OFFSET`. Pencarian berlaku untuk judul dan isi artikel. Halaman yang diminta di luar rentang dipindahkan ke halaman terakhir yang tersedia.

```php
$count = $this->conn->prepare(
    'SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ? OR isi LIKE ?'
);
$count->bind_param('ss', $pattern, $pattern);

$stmt = $this->conn->prepare(
    'SELECT id, judul, kategori, status, tag, isi FROM artikel
     WHERE judul LIKE ? OR isi LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?'
);
```

Prepared statement menjaga kata kunci sebagai nilai, bukan bagian dari susunan SQL. Metadata respons berisi halaman saat ini, jumlah baris per halaman, total hasil, dan jumlah halaman.

#### Langkah 3: Menyediakan kontrol daftar

`module/artikel/index.php` menyediakan kolom pencarian, pilihan 5, 10, atau 20 artikel, area status, tabel, dan navigasi halaman. Endpoint dan URL tindakan diberikan kepada JavaScript melalui atribut `data`. Halaman tetap menyediakan tombol tambah, ubah, dan hapus yang telah ada.

#### Langkah 4: Mengirim request dengan Fetch

`assets/js/artikel-list.js` menunggu 350 milidetik setelah pengguna mengetik sebelum mengirim pencarian. Perubahan kata kunci memulai kembali dari halaman pertama. Request sebelumnya dibatalkan ketika pengguna melakukan pencarian baru. Respons ditampilkan dengan `textContent` dan elemen DOM, sehingga teks artikel tidak ditafsirkan sebagai HTML.

```javascript
const params = new URLSearchParams({
    q: input.value.trim(),
    page: String(currentPage),
    per_page: pageSize.value
});
const response = await fetch(endpoint + '?' + params, {
    headers: { Accept: 'application/json' },
    signal: controller.signal,
    credentials: 'same-origin'
});
```

Saat request berjalan, halaman memberi status memuat. Jika hasil kosong, pesan kosong ditampilkan. Jika request gagal, pesan kegagalan ditampilkan dan pengguna dapat memeriksa tab Network atau Console.

### Skenario uji pagination AJAX

| ID | Langkah | Hasil yang diharapkan |
| --- | --- | --- |
| AJ-01 | Buka daftar artikel | Berhasil. Satu artikel tampil dan endpoint memberi JSON sukses |
| AJ-02 | Tekan halaman berikutnya | Belum diuji. Database saat ini hanya memiliki satu artikel |
| AJ-03 | Tekan halaman sebelumnya | Belum diuji karena halaman kedua belum tersedia |
| AJ-04 | Cari kata yang cocok | Berhasil. Kata Contoh menampilkan satu artikel |
| AJ-05 | Cari kata tanpa hasil | Berhasil. Tabel menampilkan keterangan data kosong |
| AJ-06 | Cari dari halaman terakhir | Belum diuji karena halaman kedua belum tersedia |
| AJ-07 | Kosongkan pencarian | Berhasil. Daftar kembali menampilkan satu artikel |
| AJ-08 | Putuskan request atau server | Belum diuji |

Hasil AJ-01, AJ-04, AJ-05, dan AJ-07 diuji pada browser lokal. Navigasi halaman belum dapat dibuktikan karena hanya ada satu artikel di database. Skenario lain masih menjadi target uji.

### Bukti screenshot Modul 13

Screenshot diambil dari halaman lokal tanpa pointer menutupi isi. Data saat pengambilan hanya terdiri dari satu artikel, sehingga bukti halaman kedua belum tersedia.

![Daftar artikel dengan satu data](screenshots/38-modul13-daftar-artikel.png)

![Pencarian dengan hasil yang cocok](screenshots/39-modul13-pencarian-cocok.png)

![Pencarian tanpa hasil](screenshots/40-modul13-hasil-kosong.png)

### Skenario pengujian fungsional utama

| ID | Skenario | Catatan hasil |
| --- | --- | --- |
| TC-01 | Login dengan akun valid | Belum dijalankan pada sesi Modul 13 |
| TC-02 | Login dengan kata sandi salah | Belum dijalankan pada sesi Modul 13 |
| TC-03 | Akses halaman privat tanpa session | Belum dijalankan pada sesi Modul 13 |
| TC-04 | Logout dan mencoba tombol Back | Belum dijalankan pada sesi Modul 13 |
| TC-05 | Kirim form artikel kosong | Belum dijalankan pada sesi Modul 13 |
| TC-06 | Tambah artikel | Belum dijalankan pada sesi Modul 13 |
| TC-07 | Ubah artikel | Belum dijalankan pada sesi Modul 13 |
| TC-08 | Hapus artikel | Belum dijalankan pada sesi Modul 13 |
| TC-09 | Request API valid | Belum dijalankan pada sesi Modul 13 |
| TC-10 | Request API tidak valid | Belum dijalankan pada sesi Modul 13 |

### Debugging dan pemeriksaan

Periksa Console untuk kesalahan JavaScript. Di Network, pilih request `artikel-list.php` lalu periksa URL query, status HTTP, waktu, dan respons JSON. Jika status 400, periksa parameter. Jika status 500, baca log PHP dan periksa koneksi database. Jangan masukkan password, token session, atau data pribadi ke screenshot.

Pemeriksaan sintaks PHP berhasil untuk `api/artikel-list.php`, `class/Database.php`, dan `module/artikel/index.php`. Pemeriksaan sintaks JavaScript berhasil untuk `assets/js/artikel-list.js`. Pengujian browser mengonfirmasi respons endpoint, pencarian cocok, hasil kosong, dan reset kata kunci. Uji pagination lintas halaman belum dijalankan karena database hanya memiliki satu artikel.

### Audit performa

Modul meminta audit sedikitnya dua halaman, contohnya daftar artikel dan halaman detail atau form artikel. Catat tanggal, perangkat, jaringan, jumlah request, total data yang ditransfer, resource terbesar, request paling lambat, dan skor Lighthouse bila tersedia. Ukur kondisi awal dan kondisi setelah optimasi dengan lingkungan yang sama.

| Halaman | Kondisi | Request | Data terkirim | Resource terbesar | Catatan |
| --- | --- | --- | --- | --- | --- |
| Daftar artikel | Sebelum perubahan | Belum diukur | Belum diukur | Belum diukur | Menunggu MySQL lokal berjalan |
| Daftar artikel | Setelah pagination AJAX | Belum diukur | Belum diukur | Belum diukur | Menunggu MySQL lokal berjalan |
| Form artikel | Kondisi sekarang | Belum diukur | Belum diukur | Belum diukur | Ukur lewat Network atau Lighthouse |

Pagination membatasi jumlah baris yang dikirim setiap request. Pengurangan ukuran transfer aktual belum dinyatakan karena pengukuran sebelum dan sesudah belum tersedia.

### Evaluasi usability

Lakukan evaluasi dengan sedikitnya tiga responden nyata. Minta responden menyelesaikan tugas U01 login, U02 mencari artikel, U03 membuat artikel, U04 mengubah artikel, dan U05 logout. Setelah itu minta penilaian skala 1 sampai 5 untuk kejelasan navigasi, kemudahan pencarian, kejelasan form, pesan kesalahan, dan kemudahan mengubah data. Catat kendala dan rekomendasi tanpa nama lengkap atau informasi pribadi.

| Responden | Tugas berhasil | Kendala yang diamati | Nilai rata-rata |
| --- | --- | --- | --- |
| R1 | Belum diisi | Belum diisi | Belum diisi |
| R2 | Belum diisi | Belum diisi | Belum diisi |
| R3 | Belum diisi | Belum diisi | Belum diisi |

Data responden tidak dibuat-buat. Lengkapi tabel ini ketika evaluasi benar-benar dilakukan.

### Rubrik penilaian modul

| Aspek | Bobot | Bukti yang perlu disiapkan |
| --- | --- | --- |
| Skenario uji | 20 persen | Tabel kasus dan hasil aktual |
| Pengujian fungsional | 20 persen | Bukti tiap fitur berhasil atau gagal |
| Debugging dan verifikasi | 20 persen | Console, Network, pesan PHP, dan perbaikan |
| Audit performa | 15 persen | Data dari sedikitnya dua halaman dan kondisi pengujian |
| Evaluasi usability | 15 persen | Tiga responden nyata dan rangkuman temuan |
| Laporan | 10 persen | Analisis, kesimpulan, serta bukti pendukung |

Screenshot halaman pertama, pencarian cocok, dan hasil kosong sudah ada pada bagian bukti di atas. Screenshot halaman berikutnya dan request JSON di Network belum tersedia. Tambahkan keduanya setelah data uji mencukupi untuk menghasilkan beberapa halaman. Hindari pointer menutupi konten.
