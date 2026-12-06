<?php
$search = trim((string) ($_GET['q'] ?? ''));
$products = $db->getProducts($search);
?>
<section class="page-heading page-heading-row"><div><h1>Inventaris barang</h1><p>Data barang dari latihan1 diakses melalui class Database.</p></div><a class="button button-primary" href="<?= e(url('barang/tambah')) ?>">Tambah barang</a></section>
<section class="panel table-panel">
    <form class="toolbar" method="get" action="<?= e(url('barang/index')) ?>"><input type="search" name="q" value="<?= e($search) ?>" placeholder="Cari nama barang"><button class="button" type="submit">Cari</button></form>
    <div class="table-scroll"><table><thead><tr><th>Nama Barang</th><th>Kategori</th><th>Harga Beli</th><th>Harga Jual</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
    <?php if ($products === []): ?><tr><td colspan="6" class="empty-state">Data tidak ditemukan.</td></tr><?php else: foreach ($products as $item): ?>
    <tr><td><?= e($item['nama']) ?></td><td><?= e($item['kategori']) ?></td><td><?= e(rupiah($item['harga_beli'])) ?></td><td><?= e(rupiah($item['harga_jual'])) ?></td><td><?= (int) $item['stok'] ?></td><td class="actions"><a class="button button-small" href="<?= e(url('barang/ubah', ['id' => (int) $item['id_barang']])) ?>">Ubah</a><form method="post" action="<?= e(url('barang/hapus', ['id' => (int) $item['id_barang']])) ?>" onsubmit="return confirm('Hapus barang ini?')"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><button class="button button-danger button-small" type="submit">Hapus</button></form></td></tr>
    <?php endforeach; endif; ?>
    </tbody></table></div>
</section>
