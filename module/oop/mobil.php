<?php
$mobilA = new Mobil();
$mobilB = new Mobil('Hijau', 'Toyota', 250000000);
$sebelum = $mobilA->tampilkanInfo();
$mobilA->gantiWarna('Merah');
$sesudah = $mobilA->tampilkanInfo();
?>
<section class="page-heading"><h1>Class dan object Mobil</h1><p>Property private diatur lewat constructor dan method. Dua object dari class yang sama tetap menyimpan keadaan masing-masing.</p></section>
<div class="card-grid">
    <?php foreach ([['Mobil pertama sebelum perubahan', $sebelum], ['Mobil pertama setelah ganti warna', $sesudah], ['Mobil kedua', $mobilB->tampilkanInfo()]] as [$title, $car]): ?>
        <article class="panel data-card"><h2><?= e($title) ?></h2><dl><dt>Merk</dt><dd><?= e($car['merk']) ?></dd><dt>Warna</dt><dd><?= e($car['warna']) ?></dd><dt>Harga</dt><dd><?= e(rupiah($car['harga'])) ?></dd></dl></article>
    <?php endforeach; ?>
</div>
<section class="panel explanation"><h2>Konsep yang dipakai</h2><p><code>__construct()</code> mengisi property saat object dibuat. Method <code>gantiWarna()</code> mengubah satu object. Property private mencegah perubahan langsung dari luar class.</p></section>
