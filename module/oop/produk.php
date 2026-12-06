<?php
$produk = new Produk('PRD-001', 'Keyboard Mekanis', 425000, 8);
$produk->ubahHarga(399000);
$produk->tambahStok(4);
$data = $produk->tampilkanInfo();
?>
<section class="page-heading"><h1>Class Produk</h1><p>Property bersifat private. Harga diubah melalui <code>ubahHarga()</code> dan jumlah persediaan melalui <code>tambahStok()</code>.</p></section>
<article class="panel data-card product-demo"><span class="feature-number">CLASS PRODUK</span><h2><?= e($data['nama']) ?></h2><dl><dt>Kode</dt><dd><?= e($data['kode']) ?></dd><dt>Harga setelah perubahan</dt><dd><?= e(rupiah($data['harga'])) ?></dd><dt>Stok setelah penambahan</dt><dd><?= (int) $data['stok'] ?> unit</dd></dl></article>
