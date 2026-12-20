<section class="page-heading page-heading-row">
    <div><h1>Artikel API</h1><p>Kelola artikel melalui REST API dan Fetch tanpa memuat ulang halaman.</p></div>
    <button type="button" class="button" id="api-refresh">Muat ulang data</button>
</section>
<div id="artikel-api" data-endpoint="<?= e(url('api/artikel.php')) ?>" data-csrf="<?= Auth::check() ? e(csrf_token()) : '' ?>">
    <section class="panel api-panel">
        <h2><?= Auth::check() ? 'Form artikel' : 'Akses penulisan' ?></h2>
        <?php if (Auth::check()): ?>
        <form id="form-artikel-api" class="form-grid">
            <label class="form-field">Judul<input name="judul" maxlength="150" required></label>
            <label class="form-field">Kategori<select name="kategori" required><option value="">Memuat kategori</option></select></label>
            <label class="form-field">Status<select name="status"><option value="draft">Draft</option><option value="terbit">Terbit</option></select></label>
            <label class="form-field">Tag<input name="tag" maxlength="200"></label>
            <label class="form-field api-wide">Isi artikel<textarea name="isi" rows="5" required></textarea></label>
            <div class="form-actions api-wide"><button class="button button-primary" type="submit" id="api-save">Simpan artikel</button><button class="button" type="button" id="api-cancel" hidden>Batal ubah</button></div>
        </form>
        <button class="button button-small" type="button" id="api-validation">Uji validasi kosong</button>
        <?php else: ?>
        <p>Login diperlukan untuk menambah, mengubah, dan menghapus artikel.</p>
        <a class="button button-primary" href="<?= e(url('auth/login')) ?>">Login</a>
        <button class="button" type="button" id="api-guest-test">Uji POST tanpa login</button>
        <?php endif; ?>
        <p id="pesan-api" class="api-message" role="status" aria-live="polite"></p>
    </section>
    <section class="panel api-panel"><h2>Daftar artikel dari API</h2><div id="daftar-artikel" class="api-list" aria-live="polite">Data akan dimuat.</div></section>
    <section class="panel api-panel"><h2>Riwayat request</h2><p>Periksa juga tab Network di DevTools untuk melihat request dan response di browser.</p><div id="api-log" class="api-log" aria-live="polite"></div></section>
</div>
<script src="<?= e(url('assets/js/artikel-api.js')) ?>" defer></script>
