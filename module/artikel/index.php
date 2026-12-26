<section class="page-heading page-heading-row">
    <div><h1>Daftar artikel</h1><p>Cari artikel dan telusuri hasil per halaman tanpa memuat ulang.</p></div>
    <a class="button button-primary" href="<?= e(url('artikel/tambah')) ?>">Tambah artikel</a>
</section>
<section id="artikel-list" class="panel table-panel"
         data-endpoint="<?= e(url('api/artikel-list.php')) ?>"
         data-edit-url="<?= e(url('artikel/ubah')) ?>"
         data-delete-url="<?= e(url('artikel/hapus')) ?>"
         data-csrf="<?= e(csrf_token()) ?>">
    <div class="article-toolbar">
        <label class="form-field article-search">Cari judul atau isi
            <input id="artikel-search" type="search" maxlength="100" placeholder="Ketik kata kunci artikel" autocomplete="off">
        </label>
        <label class="form-field article-page-size">Data per halaman
            <select id="artikel-page-size">
                <option value="5">5</option>
                <option value="10" selected>10</option>
                <option value="20">20</option>
            </select>
        </label>
    </div>
    <p id="artikel-list-status" class="article-list-status" role="status" aria-live="polite">Memuat artikel...</p>
    <div class="table-scroll">
        <table>
            <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Aksi</th></tr></thead>
            <tbody id="artikel-list-rows"><tr><td colspan="5" class="empty-state">Memuat artikel...</td></tr></tbody>
        </table>
    </div>
    <nav id="artikel-pagination" class="article-pagination" aria-label="Navigasi halaman artikel"></nav>
</section>
<script src="<?= e(url('assets/js/artikel-list.js')) ?>" defer></script>
